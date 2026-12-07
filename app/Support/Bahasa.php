<?php

namespace App\Support;

/**
 * Pembantu untuk situs dua bahasa (Indonesia default, English di /en).
 *
 * Setiap rute publik punya kembaran berawalan "en." (lihat routes/web.php),
 * jadi cukup panggil Bahasa::route('galeri.index') dan hasilnya otomatis
 * mengikuti bahasa halaman yang sedang dibuka.
 */
class Bahasa
{
    public const DAFTAR = ['id' => 'Indonesia', 'en' => 'English'];

    public static function en(): bool
    {
        return app()->getLocale() === 'en';
    }

    /** URL rute publik dalam bahasa yang sedang aktif (atau bahasa tertentu). */
    public static function route(string $nama, mixed $parameter = [], ?string $bahasa = null): string
    {
        $bahasa ??= app()->getLocale();

        return route(($bahasa === 'en' ? 'en.' : '').$nama, $parameter);
    }

    /** Halaman yang sama dalam bahasa lain, termasuk query string (filter, nomor halaman). */
    public static function url(string $bahasa): string
    {
        $rute = request()->route();
        $nama = $rute?->getName();

        if (! $nama) {
            return $bahasa === 'en' ? url('/en') : url('/');
        }

        $dasar = str_starts_with($nama, 'en.') ? substr($nama, 3) : $nama;
        $url = self::route($dasar, $rute->parameters(), $bahasa);
        $query = request()->getQueryString();

        return $query ? $url.'?'.$query : $url;
    }

    /** Untuk og:locale. */
    public static function ogLocale(): string
    {
        return self::en() ? 'en_US' : 'id_ID';
    }
}
