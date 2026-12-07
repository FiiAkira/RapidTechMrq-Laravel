<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Post;
use App\Support\FotoBukti;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('q'));
        $status = in_array($request->query('status'), ['lunas', 'belum'], true) ? $request->query('status') : null;

        $invoices = Invoice::with('customer')
            ->when($cari, function ($q) use ($cari) {
                $q->where(function ($q) use ($cari) {
                    $q->where('nomor', 'like', "%{$cari}%")
                        ->orWhere('perangkat', 'like', "%{$cari}%")
                        ->orWhereHas('customer', fn ($c) => $c->where('nama', 'like', "%{$cari}%")->orWhere('wa', 'like', '%'.ltrim($cari, '0').'%'));
                });
            })
            ->when($status, fn ($q) => $q->where('status_bayar', $status))
            ->latest('tanggal')->latest('id')
            ->paginate(20)->withQueryString();

        $bulanIni = Invoice::antara(today()->startOfMonth(), today()->endOfMonth());
        $ringkasan = [
            'jumlah' => (clone $bulanIni)->count(),
            'omzet' => (int) (clone $bulanIni)->where('status_bayar', 'lunas')->sum('total'),
            'belum' => Invoice::where('status_bayar', 'belum')->count(),
            'nilai_belum' => (int) Invoice::where('status_bayar', 'belum')->sum('total'),
        ];

        return view('admin.invoices.index', compact('invoices', 'cari', 'status', 'ringkasan'));
    }

    public function create(Request $request): View
    {
        // Dari kalender bisa langsung membuat invoice di tanggal tertentu (tidak boleh di masa depan)
        $tanggal = today();
        if ($request->filled('tanggal')) {
            try {
                $tanggal = min(today(), Carbon::parse($request->query('tanggal'))->startOfDay());
            } catch (\Throwable) {
                $tanggal = today();
            }
        }

        $invoice = new Invoice([
            'tanggal' => $tanggal,
            'status_bayar' => 'lunas',
            'metode_bayar' => 'Tunai',
        ]);
        $pelanggan = $request->query('pelanggan') ? Customer::find($request->query('pelanggan')) : null;

        return view('admin.invoices.form', compact('invoice', 'pelanggan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        $invoice = DB::transaction(function () use ($request, $data) {
            $customer = $this->pelanggan($data);
            $tanggal = Carbon::parse($data['tanggal']);

            $invoice = Invoice::create([
                'nomor' => Invoice::nomorBaru($tanggal),
                'customer_id' => $customer->id,
                'tanggal' => $tanggal,
                'perangkat' => $data['perangkat'],
                'layanan' => $data['layanan'],
                'keluhan' => $data['keluhan'],
                'pengerjaan' => $data['pengerjaan'] ?? null,
                'teknisi' => $data['teknisi'] ?? null,
                'total' => $this->total($data['items']),
                'status_bayar' => $data['status_bayar'],
                'metode_bayar' => $data['metode_bayar'] ?? null,
                'bukti_bayar' => $request->hasFile('bukti_bayar') ? FotoBukti::simpan($request->file('bukti_bayar')) : null,
                'garansi_sampai' => $tanggal->copy()->addMonthsNoOverflow(Invoice::GARANSI_BULAN),
            ]);
            $invoice->items()->createMany($this->items($data['items']));

            return $invoice;
        });

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('status', 'Invoice '.$invoice->nomor.' berhasil diterbitkan.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load('customer', 'items');
        $riwayat = $invoice->customer->invoices()->whereKeyNot($invoice->id)->latest('tanggal')->take(5)->get();

        return view('admin.invoices.show', compact('invoice', 'riwayat'));
    }

    public function edit(Invoice $invoice): View
    {
        $invoice->load('customer', 'items');

        return view('admin.invoices.form', ['invoice' => $invoice, 'pelanggan' => $invoice->customer]);
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $data = $this->validasi($request, $invoice);

        DB::transaction(function () use ($request, $data, $invoice) {
            $customer = $this->pelanggan($data);
            $tanggal = Carbon::parse($data['tanggal']);

            if ($request->boolean('hapus_bukti') || $request->hasFile('bukti_bayar')) {
                FotoBukti::hapus($invoice->bukti_bayar);
                $invoice->bukti_bayar = null;
            }
            if ($request->hasFile('bukti_bayar')) {
                $invoice->bukti_bayar = FotoBukti::simpan($request->file('bukti_bayar'));
            }

            // Nomor invoice sengaja tidak berubah supaya nota yang sudah dikirim tetap cocok.
            $invoice->fill([
                'customer_id' => $customer->id,
                'tanggal' => $tanggal,
                'perangkat' => $data['perangkat'],
                'layanan' => $data['layanan'],
                'keluhan' => $data['keluhan'],
                'pengerjaan' => $data['pengerjaan'] ?? null,
                'teknisi' => $data['teknisi'] ?? null,
                'total' => $this->total($data['items']),
                'status_bayar' => $data['status_bayar'],
                'metode_bayar' => $data['metode_bayar'] ?? null,
                'garansi_sampai' => $tanggal->copy()->addMonthsNoOverflow(Invoice::GARANSI_BULAN),
            ])->save();

            $invoice->items()->delete();
            $invoice->items()->createMany($this->items($data['items']));
        });

        return redirect()->route('admin.invoices.show', $invoice)->with('status', 'Invoice '.$invoice->nomor.' diperbarui.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        FotoBukti::hapus($invoice->bukti_bayar);
        $nomor = $invoice->nomor;
        $invoice->delete();

        return redirect()->route('admin.invoices.index')->with('status', 'Invoice '.$nomor.' dihapus. Data pelanggan tetap tersimpan.');
    }

    /** Bukti bayar hanya bisa dibuka admin yang login (rute ini ada di grup middleware auth). */
    public function bukti(Invoice $invoice): StreamedResponse
    {
        abort_unless($invoice->bukti_bayar && Storage::disk(FotoBukti::DISK)->exists($invoice->bukti_bayar), 404);

        return Storage::disk(FotoBukti::DISK)->response($invoice->bukti_bayar, 'bukti-'.$invoice->nomor.'.jpg', [
            'Cache-Control' => 'private, no-store',
        ]);
    }

    // ------------------------------------------------------------------

    private function validasi(Request $request, ?Invoice $invoice = null): array
    {
        $request->merge(['wa' => Customer::normalisasiWa($request->input('wa'))]);

        $data = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'nama' => ['required', 'string', 'max:100'],
            'wa' => ['nullable', 'string', 'regex:/^62\d{8,13}$/'],
            'perangkat' => ['required', 'string', 'max:150'],
            'layanan' => ['required', Rule::in(Post::LAYANAN)],
            'keluhan' => ['required', 'string', 'max:2000'],
            'pengerjaan' => ['nullable', 'string', 'max:3000'],
            'teknisi' => ['nullable', Rule::in(Invoice::TEKNISI)],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.deskripsi' => ['required', 'string', 'max:150'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:999'],
            'items.*.harga' => ['required', 'integer', 'min:0', 'max:100000000'],
            'items.*.diskon' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'status_bayar' => ['required', Rule::in(['lunas', 'belum'])],
            'metode_bayar' => ['nullable', 'required_if:status_bayar,lunas', Rule::in(Invoice::METODE)],
            'bukti_bayar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ], [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'wa.regex' => 'Nomor WhatsApp tidak valid. Contoh: 0812-3456-7890.',
            'perangkat.required' => 'Merek / tipe laptop wajib diisi.',
            'layanan.required' => 'Pilih jenis layanan.',
            'keluhan.required' => 'Kerusakan / kendala wajib diisi.',
            'tanggal.required' => 'Tanggal servis wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal servis tidak boleh di masa depan.',
            'items.required' => 'Minimal satu rincian biaya.',
            'items.min' => 'Minimal satu rincian biaya.',
            'items.*.deskripsi.required' => 'Setiap rincian biaya harus punya keterangan.',
            'items.*.qty.min' => 'Jumlah minimal 1.',
            'items.*.harga.required' => 'Setiap rincian biaya harus punya harga.',
            'items.*.harga.integer' => 'Harga harus berupa angka.',
            'items.*.diskon.integer' => 'Diskon harus berupa angka.',
            'metode_bayar.required_if' => 'Pilih metode pembayaran untuk invoice yang sudah lunas.',
            'bukti_bayar.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_bayar.mimes' => 'Bukti pembayaran harus JPG, PNG, atau WebP.',
            'bukti_bayar.max' => 'Ukuran bukti pembayaran maksimal 8 MB.',
        ]);

        // Potongan tidak boleh lebih besar dari harganya sendiri.
        foreach ($data['items'] as $i => $item) {
            if ((int) ($item['diskon'] ?? 0) > (int) $item['harga']) {
                throw ValidationException::withMessages([
                    "items.{$i}.diskon" => 'Diskon "'.$item['deskripsi'].'" melebihi harganya.',
                ]);
            }
        }

        // Nomor WA yang sudah dipakai pelanggan lain tidak boleh "diambil alih" diam-diam.
        if (! empty($data['wa']) && ! empty($data['customer_id'])) {
            $pemilik = Customer::where('wa', $data['wa'])->where('id', '!=', $data['customer_id'])->first();
            if ($pemilik) {
                throw ValidationException::withMessages([
                    'wa' => 'Nomor WA ini sudah tercatat atas nama '.$pemilik->nama.'. Pilih pelanggan itu dari pencarian.',
                ]);
            }
        }

        return $data;
    }

    /** Pelanggan lama (dipilih / nomor WA cocok) dipakai lagi; kalau belum ada, dibuat baru. */
    private function pelanggan(array $data): Customer
    {
        $customer = ! empty($data['customer_id'])
            ? Customer::find($data['customer_id'])
            : (! empty($data['wa']) ? Customer::where('wa', $data['wa'])->first() : null);

        if ($customer) {
            $customer->nama = $data['nama'];
            if (! empty($data['wa'])) {
                $customer->wa = $data['wa'];
            }
            $customer->save();

            return $customer;
        }

        return Customer::create(['nama' => $data['nama'], 'wa' => $data['wa'] ?? null]);
    }

    private function items(array $items): array
    {
        return array_map(fn ($i) => [
            'deskripsi' => trim($i['deskripsi']),
            'qty' => (int) $i['qty'],
            'harga' => (int) $i['harga'],
            'diskon' => (int) ($i['diskon'] ?? 0),
        ], array_values($items));
    }

    private function total(array $items): int
    {
        return array_sum(array_map(fn ($i) => (int) $i['qty'] * max(0, (int) $i['harga'] - (int) ($i['diskon'] ?? 0)), $items));
    }
}
