<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Bukti pembayaran disimpan di disk "local" (storage/app/private), BUKAN di folder publik,
 * karena biasanya memuat nomor rekening / nama pengirim. File hanya bisa dibuka lewat
 * rute admin yang butuh login.
 *
 * Foto diperkecil ke sisi terpanjang 1600 px (tanpa dipotong) supaya hemat ruang.
 */
class FotoBukti
{
    public const DISK = 'local';
    public const SISI_MAKS = 1600;

    public static function simpan(UploadedFile $file): string
    {
        $nama = 'bukti-bayar/'.now()->format('Y/m').'/'.Str::random(24).'.jpg';
        $gambar = extension_loaded('gd') ? @imagecreatefromstring((string) @file_get_contents($file->getRealPath())) : false;

        if ($gambar === false) {
            return $file->store('bukti-bayar/'.now()->format('Y/m'), self::DISK);
        }

        if (function_exists('exif_read_data')) {
            $sudut = match (@exif_read_data($file->getRealPath())['Orientation'] ?? 1) {
                3 => 180, 6 => -90, 8 => 90, default => 0,
            };
            if ($sudut) {
                $gambar = imagerotate($gambar, $sudut, 0);
            }
        }

        $w = imagesx($gambar);
        $h = imagesy($gambar);
        $skala = min(1, self::SISI_MAKS / max($w, $h));
        $baru = imagecreatetruecolor((int) round($w * $skala), (int) round($h * $skala));
        imagefill($baru, 0, 0, imagecolorallocate($baru, 255, 255, 255));
        imagecopyresampled($baru, $gambar, 0, 0, 0, 0, imagesx($baru), imagesy($baru), $w, $h);

        ob_start();
        imagejpeg($baru, null, 85);
        Storage::disk(self::DISK)->put($nama, ob_get_clean());

        return $nama;
    }

    public static function hapus(?string $path): void
    {
        if ($path) {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
