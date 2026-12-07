<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pelanggan, invoice servis, dan rincian biaya per invoice.
     */
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('wa', 20)->nullable()->unique(); // format 62xxxxxxxxxx, dipakai untuk mengenali pelanggan lama
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('nomor', 20)->unique();             // contoh: RT-2610-0001
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->date('tanggal');
            $table->string('perangkat');                       // merek & tipe laptop
            $table->string('layanan', 50);
            $table->text('keluhan');                           // kerusakan / kendala dari pelanggan
            $table->text('pengerjaan')->nullable();            // deskripsi yang dikerjakan teknisi
            $table->string('teknisi', 50)->nullable();
            $table->unsignedBigInteger('total')->default(0);   // rupiah
            $table->string('status_bayar', 10)->default('belum'); // lunas | belum
            $table->string('metode_bayar', 20)->nullable();    // Tunai | Transfer | QRIS
            $table->string('bukti_bayar')->nullable();         // path di disk privat
            $table->date('garansi_sampai')->nullable();
            $table->timestamps();
        });

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->string('deskripsi');
            $table->unsignedInteger('qty')->default(1);
            $table->unsignedBigInteger('harga');               // harga satuan, rupiah
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('customers');
    }
};
