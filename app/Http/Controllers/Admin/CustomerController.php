<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Support\FotoBukti;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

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
