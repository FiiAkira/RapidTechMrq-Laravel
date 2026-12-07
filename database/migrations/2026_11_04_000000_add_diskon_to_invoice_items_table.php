<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Potongan harga per unit untuk setiap rincian biaya.
 * Contoh: harga 300.000, diskon 50.000 -> nota menampilkan Rp 300.000 dicoret jadi Rp 250.000.
 * Data lama otomatis bernilai 0 (tanpa diskon), jadi tidak ada yang berubah.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->unsignedInteger('diskon')->default(0)->after('harga');
        });
    }

    public function down(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->dropColumn('diskon');
        });
    }
};
