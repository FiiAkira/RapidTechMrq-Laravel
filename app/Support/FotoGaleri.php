<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Menyimpan foto galeri ke disk "public" sambil mengecilkan ukurannya,
 * supaya halaman tetap ringan dibuka dengan sinyal seluler.
 *
 * - Dipotong kotak 1:1 dan diperkecil ke maksimal 1600 x 1600 px
 * - Orientasi foto HP diperbaiki (EXIF)
 * - Disimpan sebagai JPEG progresif kualitas 82. Sengaja JPEG, bukan WebP,
 *   karena preview link di WhatsApp/Facebook paling andal dengan JPEG.
 * - Kalau ekstensi GD tidak ada di server, file disimpan apa adanya
 */
class FotoGaleri
{
    public const SISI_MAKS = 1600;

    public static function simpan(UploadedFile $file, string $folder = 'galeri'): string
    {
        if (! extension_loaded('gd')) {
            return $file->store($folder, 'public');
        }

        $isi = @file_get_contents($file->getRealPath());
        $gambar = $isi !== false ? @imagecreatefromstring($isi) : false;

        if ($gambar === false) {
            return $file->store($folder, 'public');
        }

        $gambar = self::perbaikiOrientasi($gambar, $file->getRealPath());
        $gambar = self::perkecil($gambar);

        $nama = $folder.'/'.now()->format('Ymd').'-'.Str::random(10).'.jpg';

        ob_start();
        imageinterlace($gambar, true);
        imagejpeg($gambar, null, 82);
        $hasil = ob_get_clean();

        Storage::disk('public')->put($nama, $hasil);

        return $nama;
    }

    public static function hapus(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Potong tengah jadi kotak 1:1 (rasio kartu galeri), perkecil ke SISI_MAKS,
     * dan taruh di atas latar putih (PNG transparan tidak jadi hitam di JPEG).
     * Foto dari editor di admin sudah kotak, jadi di sini hanya jaring pengaman.
     */
    private static function perkecil(\GdImage $gambar): \GdImage
    {
        $w = imagesx($gambar);
        $h = imagesy($gambar);
        $potong = min($w, $h);
        $sisi = min(self::SISI_MAKS, $potong);

        $baru = imagecreatetruecolor($sisi, $sisi);
        imagefill($baru, 0, 0, imagecolorallocate($baru, 255, 255, 255));
        imagecopyresampled($baru, $gambar, 0, 0, (int) (($w - $potong) / 2), (int) (($h - $potong) / 2), $sisi, $sisi, $potong, $potong);

        return $baru;
    }

    private static function perbaikiOrientasi(\GdImage $gambar, string $path): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $gambar;
        }

        $exif = @exif_read_data($path);
        $sudut = match ($exif['Orientation'] ?? 1) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($sudut === 0) {
            return $gambar;
        }

        return imagerotate($gambar, $sudut, 0);
    }
}
