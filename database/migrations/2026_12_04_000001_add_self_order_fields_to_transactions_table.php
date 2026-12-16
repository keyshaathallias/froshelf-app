<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah dukungan Portal Pemesanan Mandiri Pelanggan (F-12) pada tabel transactions:
     * - user_id dibuat nullable (pesanan mandiri pelanggan belum diproses staf)
     * - kanal diperluas menjadi ['toko', 'wa', 'web']
     * - pickup_code (unique nullable) untuk verifikasi QR/kode Ambil di Toko
     * - courier_info (nullable) untuk info driver GoSend/Grab/Lalamove
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });

            DB::statement('ALTER TABLE transactions MODIFY COLUMN user_id BIGINT UNSIGNED NULL');
            DB::statement("ALTER TABLE transactions MODIFY COLUMN kanal ENUM('toko', 'wa', 'web') NOT NULL DEFAULT 'toko'");

            Schema::table('transactions', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
                $table->string('pickup_code', 20)->nullable()->unique()->after('ongkir');
                $table->string('courier_info', 150)->nullable()->after('pickup_code');
            });

            return;
        }

        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->enum('kanal', ['toko', 'wa', 'web'])->default('toko')->change();
            $table->string('pickup_code', 20)->nullable()->unique()->after('ongkir');
            $table->string('courier_info', 150)->nullable()->after('pickup_code');
        });
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropUnique(['pickup_code']);
                $table->dropColumn(['pickup_code', 'courier_info']);
                $table->dropForeign(['user_id']);
            });

            DB::statement("ALTER TABLE transactions MODIFY COLUMN kanal ENUM('toko', 'wa') NOT NULL DEFAULT 'toko'");
            DB::statement('ALTER TABLE transactions MODIFY COLUMN user_id BIGINT UNSIGNED NOT NULL');

            Schema::table('transactions', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            });

            return;
        }

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropUnique(['pickup_code']);
            $table->dropColumn(['pickup_code', 'courier_info']);
            $table->enum('kanal', ['toko', 'wa'])->default('toko')->change();
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }
};
