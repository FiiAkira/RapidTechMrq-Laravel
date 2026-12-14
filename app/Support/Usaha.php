<?php

namespace App\Support;

use App\Models\Invoice;
use Throwable;

/**
 * Data usaha untuk halaman publik: titik layanan, tim, dan angka "Laptop Ditangani".
 * Sumber datanya config/rapidtech.php dan tabel invoice.
 */
class Usaha
{
    /**
     * Titik layanan beserta URL foto rumahnya (null kalau file foto belum diunggah).
     *
     * @return array<int, array{nama: string, alamat: string, lat: float, lng: float, kontak: string, wa: string, wa_tampil: string, foto: ?string, patokan: string}>
     */
    public static function lokasi(): array
    {
        return array_map(function (array $l): array {
            $foto = $l['foto'] ?? null;
            $l['foto'] = $foto && is_file(public_path(ltrim($foto, '/'))) ? $foto : null;
            $l['patokan'] = (string) ($l['patokan'] ?? '');

            return $l;
        }, config('rapidtech.lokasi', []));
    }

    /** @return array<int, array{name: string, phone: string, display: string}> */
    public static function tim(): array
    {
        return config('rapidtech.tim', []);
    }

    /**
     * Jumlah laptop yang sudah ditangani: angka awal (sebelum pencatatan invoice)
     * ditambah jumlah invoice. Bertambah sendiri setiap admin membuat invoice baru.
     */
    public static function laptopDitangani(): int
    {
        $awal = (int) config('rapidtech.statistik.laptop_awal', 0);

        try {
            return $awal + Invoice::count();
        } catch (Throwable) {
            // Database belum siap (misalnya saat deploy baru): tampilkan angka awal saja.
            return $awal;
        }
    }

    /**
     * Daftar video sorotan dari config/rapidtech.php, sudah dinormalisasi menjadi
     * tipe 'instagram' (URL embed) atau 'file' (MP4 lokal yang file-nya ada).
     *
     * @return array<int, array{judul: ?string, kategori: ?string, tipe: string, src: string, link: ?string}>
     */
    public static function video(): array
    {
        $hasil = [];
        foreach (config('rapidtech.video', []) as $v) {
            $judul = filled($v['judul'] ?? null) ? (string) $v['judul'] : null;
            $kategori = filled($v['kategori'] ?? null) ? (string) $v['kategori'] : null;

            $file = $v['file'] ?? null;
            if ($file && is_file(public_path(ltrim($file, '/')))) {
                $hasil[] = [
                    'judul' => $judul,
                    'kategori' => $kategori,
                    'tipe' => 'file',
                    'src' => $file,
                    'link' => $v['instagram'] ?? null,
                ];
                continue;
            }

            $ig = trim((string) ($v['instagram'] ?? ''));
            if ($ig !== '' && preg_match('~instagram\.com/(?:[^/]+/)?(reel|reels|p|tv)/([A-Za-z0-9_-]+)~i', $ig, $m)) {
                $jenis = strtolower($m[1]) === 'p' ? 'p' : 'reel';
                $kode = $m[2];
                $hasil[] = [
                    'judul' => $judul,
                    'kategori' => $kategori,
                    'tipe' => 'instagram',
                    'src' => "https://www.instagram.com/{$jenis}/{$kode}/embed/",
                    'link' => $ig,
                ];
            }
        }

        return $hasil;
    }
}
