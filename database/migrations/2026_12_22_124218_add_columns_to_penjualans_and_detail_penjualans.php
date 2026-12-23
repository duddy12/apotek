<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penjualans', function (Blueprint $table) {
            $table->string('nomor_penjualan')->unique();

            $table->foreignId('user_id')
                ->constrained('users');

            $table->dateTime('tanggal_penjualan');

            $table->decimal('total_harga', 15, 2)->default(0);
            $table->decimal('bayar', 15, 2)->default(0);
            $table->decimal('kembalian', 15, 2)->default(0);
        });

        Schema::table('detail_penjualans', function (Blueprint $table) {
            $table->foreignId('penjualan_id')
                ->constrained('penjualans')
                ->cascadeOnDelete();

            $table->foreignId('obat_id')
                ->constrained('obat');

            $table->foreignId('batch_obat_id')
                ->constrained('batch_obat');

            $table->unsignedInteger('jumlah');
            $table->decimal('harga_jual', 15, 2);
            $table->decimal('subtotal', 15, 2);
        });
    }

    public function down(): void
    {
        Schema::table('detail_penjualans', function (Blueprint $table) {
            $table->dropForeign(['penjualan_id']);
            $table->dropForeign(['obat_id']);
            $table->dropForeign(['batch_obat_id']);

            $table->dropColumn([
                'penjualan_id',
                'obat_id',
                'batch_obat_id',
                'jumlah',
                'harga_jual',
                'subtotal',
            ]);
        });

        Schema::table('penjualans', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['nomor_penjualan']);

            $table->dropColumn([
                'nomor_penjualan',
                'user_id',
                'tanggal_penjualan',
                'total_harga',
                'bayar',
                'kembalian',
            ]);
        });
    }
};