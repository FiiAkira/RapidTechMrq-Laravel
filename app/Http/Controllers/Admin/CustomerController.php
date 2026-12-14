<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Support\FotoBukti;
use App\Support\XlsxWriter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('q'));

        $customers = Customer::query()
            ->withCount('invoices')
            ->withSum('invoices as total_belanja', 'total')
            ->withMax('invoices as servis_terakhir', 'tanggal')
            ->when($cari, fn ($q) => $this->filter($q, $cari))
            ->orderByDesc('servis_terakhir')
            ->paginate(25)->withQueryString();

        return view('admin.customers.index', compact('customers', 'cari'));
    }

    public function show(Customer $customer): View
    {
        $invoices = $customer->invoices()->with('items')->latest('tanggal')->latest('id')->get();

        return view('admin.customers.show', compact('customer', 'invoices'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $request->merge(['wa' => Customer::normalisasiWa($request->input('wa'))]);
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'wa' => ['nullable', 'regex:/^62\d{8,13}$/', Rule::unique('customers', 'wa')->ignore($customer->id)],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'wa.regex' => 'Nomor WhatsApp tidak valid.',
            'wa.unique' => 'Nomor WhatsApp ini sudah dipakai pelanggan lain.',
        ]);

        $customer->update($data);

        return back()->with('status', 'Data pelanggan diperbarui.');
    }

    /**
     * Hapus pelanggan beserta semua invoice dan rincian biayanya.
     * File bukti bayar dihapus setelah database berhasil, supaya kalau ada yang gagal
     * tidak ada invoice yang tersisa tanpa buktinya.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        $nama = $customer->nama;
        $bukti = $customer->invoices()->whereNotNull('bukti_bayar')->pluck('bukti_bayar');
        $jumlah = 0;

        DB::transaction(function () use ($customer, &$jumlah) {
            $ids = $customer->invoices()->pluck('id');
            $jumlah = $ids->count();
            // Rincian dihapus eksplisit, tidak bergantung pada pengaturan foreign key SQLite.
            InvoiceItem::whereIn('invoice_id', $ids)->delete();
            Invoice::whereIn('id', $ids)->delete();
            $customer->delete();
        });

        $bukti->each(fn ($path) => FotoBukti::hapus($path));

        $pesan = $jumlah
            ? "Pelanggan {$nama} dihapus beserta {$jumlah} invoice."
            : "Pelanggan {$nama} dihapus.";

        return redirect()->route('admin.customers.index')->with('status', $pesan);
    }

    /**
     * Export data pelanggan ke Excel (.xlsx): sheet "Pelanggan" (ringkasan per orang)
     * dan sheet "Riwayat Servis" (satu baris per invoice).
     *
     * Bisa dibatasi kata kunci (sama dengan pencarian di daftar) dan periode tanggal servis.
     * Kalau periode diisi, hanya pelanggan yang servis di periode itu yang ikut, dan angka
     * jumlah servis / total transaksi dihitung dalam periode tersebut.
     */
    public function export(Request $request): BinaryFileResponse
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $cari = trim((string) ($data['q'] ?? ''));
        $dari = filled($data['dari'] ?? null) ? Carbon::parse($data['dari'])->startOfDay() : null;
        $sampai = filled($data['sampai'] ?? null) ? Carbon::parse($data['sampai'])->endOfDay() : null;
        $adaPeriode = $dari || $sampai;
        $periode = function ($q) use ($adaPeriode, $dari, $sampai): void {
            if ($adaPeriode) {
                $q->antara($dari ?? Carbon::create(2000, 1, 1), $sampai ?? Carbon::create(2999, 12, 31));
            }
        };

        $customers = Customer::query()
            ->when($cari, fn ($q) => $this->filter($q, $cari))
            ->when($adaPeriode, fn ($q) => $q->whereHas('invoices', $periode))
            ->withCount(['invoices' => $periode])
            ->withSum(['invoices as total_belanja' => $periode], 'total')
            ->withMin(['invoices as servis_pertama' => $periode], 'tanggal')
            ->withMax(['invoices as servis_terakhir' => $periode], 'tanggal')
            ->orderBy('nama')
            ->get();

        $invoices = Invoice::query()
            ->with('customer')
            ->whereIn('customer_id', $customers->pluck('id'))
            ->tap($periode)
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();
        $terakhir = $invoices->groupBy('customer_id')->map->last();

        $tanggal = fn ($v) => $v ? Carbon::parse($v) : null;

        $barisPelanggan = $customers->values()->map(fn (Customer $c, int $i) => [
            $i + 1,
            $c->nama,
            $c->waTampil(),
            $c->wa ? 'https://wa.me/'.$c->wa : null,
            (int) $c->invoices_count,
            (int) $c->total_belanja,
            $tanggal($c->servis_pertama),
            $tanggal($c->servis_terakhir),
            $terakhir->get($c->id)?->perangkat,
            $terakhir->get($c->id)?->layanan,
            $c->catatan,
            $c->created_at,
        ]);

        $barisRiwayat = $invoices->values()->map(fn (Invoice $inv, int $i) => [
            $i + 1,
            $inv->nomor,
            $inv->tanggal,
            $inv->customer?->nama,
            $inv->customer?->waTampil(),
            $inv->perangkat,
            $inv->layanan,
            $inv->keluhan,
            $inv->pengerjaan,
            $inv->teknisi,
            (int) $inv->total,
            $inv->lunas() ? 'Lunas' : 'Belum lunas',
            $inv->metode_bayar,
            $inv->garansi_sampai,
        ]);

        $path = (new XlsxWriter)
            ->tambahSheet('Pelanggan', [
                ['label' => 'No', 'lebar' => 6, 'tipe' => XlsxWriter::ANGKA],
                ['label' => 'Nama', 'lebar' => 26],
                ['label' => 'No. WhatsApp', 'lebar' => 17],
                ['label' => 'Link WhatsApp', 'lebar' => 28],
                ['label' => 'Jumlah Servis', 'lebar' => 14, 'tipe' => XlsxWriter::ANGKA],
                ['label' => 'Total Transaksi', 'lebar' => 17, 'tipe' => XlsxWriter::RUPIAH],
                ['label' => 'Servis Pertama', 'lebar' => 15, 'tipe' => XlsxWriter::TANGGAL],
                ['label' => 'Servis Terakhir', 'lebar' => 15, 'tipe' => XlsxWriter::TANGGAL],
                ['label' => 'Perangkat Terakhir', 'lebar' => 26],
                ['label' => 'Layanan Terakhir', 'lebar' => 22],
                ['label' => 'Catatan', 'lebar' => 36],
                ['label' => 'Terdaftar Sejak', 'lebar' => 15, 'tipe' => XlsxWriter::TANGGAL],
            ], $barisPelanggan)
            ->tambahSheet('Riwayat Servis', [
                ['label' => 'No', 'lebar' => 6, 'tipe' => XlsxWriter::ANGKA],
                ['label' => 'No. Invoice', 'lebar' => 15],
                ['label' => 'Tanggal', 'lebar' => 12, 'tipe' => XlsxWriter::TANGGAL],
                ['label' => 'Nama Pelanggan', 'lebar' => 24],
                ['label' => 'No. WhatsApp', 'lebar' => 17],
                ['label' => 'Perangkat', 'lebar' => 26],
                ['label' => 'Layanan', 'lebar' => 22],
                ['label' => 'Keluhan', 'lebar' => 40],
                ['label' => 'Pengerjaan', 'lebar' => 40],
                ['label' => 'Teknisi', 'lebar' => 14],
                ['label' => 'Total', 'lebar' => 15, 'tipe' => XlsxWriter::RUPIAH],
                ['label' => 'Status Bayar', 'lebar' => 13],
                ['label' => 'Metode Bayar', 'lebar' => 13],
                ['label' => 'Garansi Sampai', 'lebar' => 15, 'tipe' => XlsxWriter::TANGGAL],
            ], $barisRiwayat)
            ->simpan();

        $nama = 'data-pelanggan-rapidtech'
            .($dari ? '_'.$dari->format('Ymd') : '')
            .($sampai ? '-'.$sampai->format('Ymd') : '')
            .'_'.now()->format('Y-m-d_Hi').'.xlsx';

        return response()->download($path, $nama, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend();
    }

    /** Pencarian cepat untuk form invoice (nama atau nomor WA). */
    public function cari(Request $request): JsonResponse
    {
        $cari = trim((string) $request->query('q'));
        if (mb_strlen($cari) < 2) {
            return response()->json([]);
        }

        $hasil = $this->filter(Customer::query(), $cari)
            ->withCount('invoices')
            ->orderBy('nama')
            ->take(8)
            ->get()
            ->map(fn (Customer $c) => [
                'id' => $c->id,
                'nama' => $c->nama,
                'wa' => $c->waTampil(),
                'servis' => $c->invoices_count,
                'perangkat' => $c->invoices()->latest('tanggal')->value('perangkat'),
            ]);

        return response()->json($hasil);
    }

    private function filter($query, string $cari)
    {
        $angka = Customer::normalisasiWa($cari);

        return $query->where(function ($q) use ($cari, $angka) {
            $q->where('nama', 'like', "%{$cari}%");
            if ($angka && strlen($angka) >= 4) {
                $q->orWhere('wa', 'like', '%'.substr($angka, 2).'%');
            }
        });
    }
}
