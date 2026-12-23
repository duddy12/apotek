<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualans';

    protected $fillable = [
        'nomor_penjualan',
        'user_id',
        'tanggal_penjualan',
        'total_harga',
        'bayar',
        'kembalian',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function details()
    {
        return $this->hasMany(
            DetailPenjualan::class,
            'penjualan_id'
        );
    }
}