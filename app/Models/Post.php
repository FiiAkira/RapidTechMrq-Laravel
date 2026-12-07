<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    /** Pilihan jenis layanan untuk tag dan filter galeri. */
    public const LAYANAN = [
        'Install Ulang OS',
        'Lisensi Windows',
        'Cleaning Internal',
        'Cleaning + Repasta',
        'Ganti Baterai',
        'Perbaikan Layar',
        'Servis Keyboard',
        'Lainnya',
    ];

    protected $fillable = ['slug', 'foto', 'foto_sebelum', 'caption', 'caption_en', 'layanan', 'tampil'];

    protected function casts(): array
    {
        return [
            'tampil' => 'boolean',
        ];
    }

    /** URL /galeri/{slug} memakai slug, bukan id. */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Hanya postingan yang tidak disembunyikan. */
    public function scopeTampil(Builder $query): Builder
    {
        return $query->where('tampil', true);
    }

    public function fotoUrl(): string
    {
        return asset('storage/'.$this->foto);
    }

    public function fotoSebelumUrl(): ?string
    {
        return $this->foto_sebelum ? asset('storage/'.$this->foto_sebelum) : null;
    }

    /** Caption sesuai bahasa halaman: versi English kalau ada, selain itu Bahasa Indonesia. */
    public function captionTampil(): string
    {
        return app()->getLocale() === 'en' && filled($this->caption_en) ? $this->caption_en : $this->caption;
    }

    /** Nama layanan untuk ditampilkan (diterjemahkan di /en). Nilai aslinya tetap dipakai untuk filter. */
    public static function labelLayanan(string $layanan): string
    {
        return __($layanan);
    }

    /** Potongan caption untuk kartu grid dan deskripsi preview link. */
    public function ringkasan(int $panjang = 120): string
    {
        return Str::limit(preg_replace('/\s+/', ' ', $this->captionTampil()), $panjang);
    }

    /** Buat slug unik dari layanan + awal caption, misalnya "cleaning-repasta-laptop-asus-rog". */
    public static function buatSlug(string $layanan, string $caption, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($layanan.' '.Str::words($caption, 5, '')) ?: 'postingan';
        $dasar = Str::limit($dasar, 80, '');
        $slug = $dasar;
        $i = 2;

        while (static::where('slug', $slug)->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))->exists()) {
            $slug = $dasar.'-'.$i++;
        }

        return $slug;
    }
}
