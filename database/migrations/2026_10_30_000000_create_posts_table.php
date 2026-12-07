<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel postingan galeri "Bukti Nyata Servis".
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();          // alamat unik untuk link share: /galeri/{slug}
            $table->string('foto');                    // path foto utama (hasil / sesudah)
            $table->string('foto_sebelum')->nullable(); // path foto sebelum servis (opsional)
            $table->text('caption');
            $table->string('layanan', 50)->index();     // dipakai untuk filter
            $table->boolean('tampil')->default(true);  // false = disembunyikan tanpa dihapus
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
