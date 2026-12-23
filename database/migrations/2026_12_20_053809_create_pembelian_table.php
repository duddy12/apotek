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
    Schema::create('pembelian', function (Blueprint $table) {
        $table->id();
        $table->string('nomor_pembelian')->unique();
        $table->foreignId('supplier_id')
            ->constrained('supplier')
            ->restrictOnDelete();
        $table->foreignId('user_id')
            ->constrained('users')
            ->restrictOnDelete();
        $table->date('tanggal_pembelian');
        $table->decimal('total_harga', 15, 2)->default(0);
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('pembelian');
}
};
