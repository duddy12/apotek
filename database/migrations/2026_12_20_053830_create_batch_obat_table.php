<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('batch_obat', function (Blueprint $table) {
        $table->id();
        $table->foreignId('obat_id')
            ->constrained('obat')
            ->restrictOnDelete();
        $table->foreignId('detail_pembelian_id')
            ->constrained('detail_pembelian')
            ->restrictOnDelete();
        $table->string('nomor_batch');
        $table->date('tanggal_kedaluwarsa');
        $table->integer('stok_awal');
        $table->integer('stok_sisa');
        $table->decimal('harga_beli', 15, 2);
        $table->timestamps();

        $table->index(['obat_id', 'tanggal_kedaluwarsa']);
    });
}

public function down(): void
{
    Schema::dropIfExists('batch_obat');
}
};
