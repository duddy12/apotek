<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchObat extends Model
{
    protected $table = 'batch_obat';

    protected $fillable = [
        'obat_id',
        'detail_pembelian_id',
        'nomor_batch',
        'tanggal_kedaluwarsa',
        'stok_awal',
        'stok_sisa',
        'harga_beli',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kedaluwarsa' => 'date',
            'stok_awal' => 'integer',
            'stok_sisa' => 'integer',
            'harga_beli' => 'decimal:2',
        ];
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }

    public function detailPembelian()
    {
        return $this->belongsTo(DetailPembelian::class, 'detail_pembelian_id');
    }
}