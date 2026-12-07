<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Invoice extends Model
{
    public const TEKNISI = ['Naufal', 'Lutfi', 'Wawan', 'Erza'];
    public const METODE = ['Tunai', 'Transfer', 'QRIS'];
    public const GARANSI_BULAN = 2;

    protected $fillable = [
        'nomor', 'customer_id', 'tanggal', 'perangkat', 'layanan', 'keluhan', 'pengerjaan',
        'teknisi', 'total', 'status_bayar', 'metode_bayar', 'bukti_bayar', 'garansi_sampai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'garansi_sampai' => 'date',
            'total' => 'integer',
        ];
    }

    /** Simpan tanggal sebagai Y-m-d (tanpa jam) supaya SQLite & MySQL konsisten dan mudah dicari per hari. */
    protected function tanggal(): Attribute
    {
        return Attribute::set(fn ($v) => $v ? Carbon::parse($v)->toDateString() : null);
    }

    protected function garansiSampai(): Attribute
    {
        return Attribute::set(fn ($v) => $v ? Carbon::parse($v)->toDateString() : null);
    }

    /**
     * Invoice dengan tanggal servis di antara dua hari (keduanya ikut dihitung).
     *
     * Jangan pakai whereBetween dengan objek Carbon langsung: Laravel mengirimnya sebagai
     * "2026-11-01 00:00:00", sedangkan kolom berisi "2026-11-01". Di SQLite perbandingannya
     * berupa teks, dan "2026-11-01" dianggap lebih kecil, sehingga invoice tanggal 1 ikut terbuang.
     */
    public function scopeAntara(Builder $query, CarbonInterface $awal, CarbonInterface $akhir): Builder
    {
        return $query->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString().' 23:59:59']);
    }

    /** URL admin memakai nomor invoice, bukan id. */
    public function getRouteKeyName(): string
    {
        return 'nomor';
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function lunas(): bool
    {
        return $this->status_bayar === 'lunas';
    }

    /** Nomor urut per bulan: RT-2610-0001, RT-2610-0002, ... */
    public static function nomorBaru(Carbon $tanggal): string
    {
        $awalan = 'RT-'.$tanggal->format('ym').'-';
        $terakhir = DB::table('invoices')->where('nomor', 'like', $awalan.'%')->lockForUpdate()->max('nomor');
        $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return $awalan.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }

    /** Total sebelum diskon (jumlah semua harga coret). Butuh relasi items. */
    public function totalNormal(): int
    {
        return (int) $this->items->sum(fn (InvoiceItem $i) => $i->subtotalNormal());
    }

    /** Total potongan dari semua rincian biaya. */
    public function totalDiskon(): int
    {
        return (int) $this->items->sum(fn (InvoiceItem $i) => $i->qty * $i->diskon);
    }

    public static function rupiah(int $nilai): string
    {
        return 'Rp '.number_format($nilai, 0, ',', '.');
    }
}
