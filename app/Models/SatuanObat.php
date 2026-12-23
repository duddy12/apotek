<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SatuanObat extends Model
{
    protected $table = 'satuan_obat';

    protected $fillable = [
        'nama_satuan',
        'singkatan',
    ];

    public function obat()
    {
        return $this->hasMany(Obat::class, 'satuan_id');
    }
}