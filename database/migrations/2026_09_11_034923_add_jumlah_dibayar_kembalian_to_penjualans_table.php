<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penjualan', function (Blueprint $table) {
            $table->decimal('jumlah_dibayar', 15, 2)->nullable()->after('total_pembayaran');
            $table->decimal('kembalian', 15, 2)->nullable()->after('jumlah_dibayar');
        });
    }

    public function down(): void
    {
        Schema::table('penjualan', function (Blueprint $table) {
            $table->dropColumn(['jumlah_dibayar', 'kembalian']);
        });
    }
};