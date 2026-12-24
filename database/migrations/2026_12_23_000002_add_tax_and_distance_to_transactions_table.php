<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'pajak')) {
                $table->unsignedBigInteger('pajak')->default(0)->after('ongkir');
            }
            if (! Schema::hasColumn('transactions', 'jarak_km')) {
                $table->decimal('jarak_km', 6, 2)->nullable()->after('alamat_pengiriman');
            }
            if (! Schema::hasColumn('transactions', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('jarak_km');
            }
            if (! Schema::hasColumn('transactions', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            foreach (['longitude', 'latitude', 'jarak_km', 'pajak'] as $col) {
                if (Schema::hasColumn('transactions', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
