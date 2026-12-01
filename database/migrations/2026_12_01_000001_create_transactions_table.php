<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_transaksi')->unique();
            $table->date('tanggal');
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->enum('kanal', ['toko', 'wa'])->default('toko');
            $table->enum('metode_pengiriman', ['ambil', 'gosend'])->nullable();
            $table->string('nama_pemesan')->nullable();
            $table->string('nomor_wa', 20)->nullable();
            $table->text('alamat_pengiriman')->nullable();
            $table->enum('tipe_harga', ['normal', 'reseller'])->default('normal');
            $table->enum('metode_bayar', ['tunai', 'transfer', 'qris']);
            $table->unsignedBigInteger('ongkir')->default(0);
            $table->unsignedBigInteger('total_harga')->default(0);
            $table->unsignedBigInteger('uang_dibayar')->nullable();
            $table->unsignedBigInteger('kembalian')->default(0);
            $table->enum('status', ['menunggu', 'diproses', 'siap_diambil_dikirim', 'selesai'])->default('menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
