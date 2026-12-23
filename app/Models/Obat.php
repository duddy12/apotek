<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'kategori_id',
        'satuan_id',
        'deskripsi',
        'harga_jual',
        'resep_dokter',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'harga_jual' => 'decimal:2',
            'resep_dokter' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriObat::class, 'kategori_id');
    }

    public function satuan()
    {
        return $this->belongsTo(SatuanObat::class, 'satuan_id');
    }

    public function batch()
    {
        return $this->hasMany(BatchObat::class, 'obat_id');
    }

    public function detailPembelian()
    {
        return $this->hasMany(DetailPembelian::class, 'obat_id');
    }
}