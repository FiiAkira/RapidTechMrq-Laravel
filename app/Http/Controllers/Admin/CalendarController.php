<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Kalender servis bulanan. Dipakai di dua tempat:
 * - mode "invoice"   : /admin/invoice/kalender   (fokus nota & pembayaran)
 * - mode "pelanggan" : /admin/pelanggan/kalender (fokus siapa yang datang, baru atau langganan)
 */
class CalendarController extends Controller
{
    public function invoice(Request $request): View
    {
        return $this->tampil($request, 'invoice');
    }

    public function pelanggan(Request $request): View
    {
        return $this->tampil($request, 'pelanggan');
    }

    private function tampil(Request $request, string $mode): View
    {
        $bulan = $this->bulan($request->query('bulan'));
        $awalGrid = $bulan->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $akhirGrid = $bulan->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $invoices = Invoice::with('customer')
            ->antara($awalGrid, $akhirGrid)
            ->orderBy('tanggal')->orderBy('id')
            ->get();

        // Tanggal servis pertama tiap pelanggan -> untuk menandai "pelanggan baru"
        $servisPertama = DB::table('invoices')
            ->whereIn('customer_id', $invoices->pluck('customer_id')->unique())
            ->groupBy('customer_id')
            ->selectRaw('customer_id, MIN(tanggal) as pertama, COUNT(*) as jumlah')
            ->get()->keyBy('customer_id');

        $perTanggal = $invoices->groupBy(fn ($i) => $i->tanggal->toDateString());

        $dipilih = null;
        if ($request->filled('tanggal')) {
            try {
                $dipilih = Carbon::parse($request->query('tanggal'))->startOfDay();
            } catch (\Throwable) {
                $dipilih = null;
            }
        } elseif ($bulan->isSameMonth(today())) {
            $dipilih = today();
        }

        $dalamBulan = $invoices->filter(fn ($i) => $i->tanggal->isSameMonth($bulan));
        $ringkasan = [
            'servis' => $dalamBulan->count(),
            'hari_aktif' => $dalamBulan->groupBy(fn ($i) => $i->tanggal->toDateString())->count(),
            'pelanggan' => $dalamBulan->pluck('customer_id')->unique()->count(),
            'baru' => $dalamBulan->filter(fn ($i) => substr((string) optional($servisPertama->get($i->customer_id))->pertama, 0, 10) === $i->tanggal->toDateString())
                ->pluck('customer_id')->unique()->count(),
            'pemasukan' => (int) $dalamBulan->where('status_bayar', 'lunas')->sum('total'),
            'tersibuk' => $dalamBulan->groupBy(fn ($i) => $i->tanggal->toDateString())->sortByDesc->count()->keys()->first(),
        ];

        // Jumlah servis terbanyak dalam sehari, untuk intensitas warna sel
        $maks = max(1, $perTanggal->map->count()->max() ?? 1);

        // Jumlah servis per bulan (semua waktu) untuk pemilih bulan
        $perBulan = DB::table('invoices')
            ->selectRaw('SUBSTR(tanggal, 1, 7) as bln, COUNT(*) as n')
            ->groupBy('bln')
            ->pluck('n', 'bln')
            ->map(fn ($n) => (int) $n);

        $hariIni = $dipilih ? ($perTanggal->get($dipilih->toDateString()) ?? collect()) : collect();

        return view('admin.calendar', compact(
            'mode', 'perBulan', 'bulan', 'awalGrid', 'akhirGrid', 'perTanggal', 'servisPertama', 'dipilih', 'hariIni', 'ringkasan', 'maks'
        ));
    }

    private function bulan(?string $nilai): Carbon
    {
        if ($nilai && preg_match('/^\d{4}-\d{2}$/', $nilai)) {
            try {
                return Carbon::createFromFormat('!Y-m', $nilai)->startOfMonth();
            } catch (\Throwable) {
                // jatuh ke bulan ini
            }
        }

        return today()->startOfMonth();
    }
}
