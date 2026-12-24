<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'snap_token')) {
                $table->string('snap_token', 255)->nullable()->after('bukti_bayar');
            }
            if (! Schema::hasColumn('transactions', 'midtrans_status')) {
                $table->string('midtrans_status', 40)->nullable()->after('snap_token');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            foreach (['midtrans_status', 'snap_token'] as $col) {
                if (Schema::hasColumn('transactions', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
