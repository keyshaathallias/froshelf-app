<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('bank_tujuan', 50)->nullable()->after('metode_bayar');
            $table->string('bukti_bayar', 255)->nullable()->after('bank_tujuan');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['bank_tujuan', 'bukti_bayar']);
        });
    }
};
