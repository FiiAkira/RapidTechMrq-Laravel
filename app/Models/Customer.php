<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = ['nama', 'wa', 'catatan'];

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /** Ubah 0812..., +62 812..., 62-812... jadi 62812... (format link wa.me). */
    public static function normalisasiWa(?string $nomor): ?string
    {
        $angka = preg_replace('/\D+/', '', (string) $nomor);
        if ($angka === '') {
            return null;
        }
        if (str_starts_with($angka, '0')) {
            $angka = '62'.substr($angka, 1);
        } elseif (str_starts_with($angka, '8')) {
            $angka = '62'.$angka;
        }

        return $angka;
    }

    /** 6282199547682 -> 0821-9954-7682 */
    public function waTampil(): ?string
    {
        if (! $this->wa) {
            return null;
        }
        $lokal = '0'.substr($this->wa, 2);

        return trim(implode('-', str_split($lokal, 4)), '-');
    }
}
