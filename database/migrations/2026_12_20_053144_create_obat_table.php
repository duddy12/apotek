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
    Schema::create('obat', function (Blueprint $table) {
        $table->id();
        $table->string('kode_obat')->unique();
        $table->string('nama_obat');
        $table->foreignId('kategori_id')
            ->constrained('kategori_obat')
            ->restrictOnDelete();
        $table->foreignId('satuan_id')
            ->constrained('satuan_obat')
            ->restrictOnDelete();
        $table->text('deskripsi')->nullable();
        $table->decimal('harga_jual', 15, 2)->default(0);
        $table->boolean('resep_dokter')->default(false);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('obat');
}
};
