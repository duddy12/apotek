<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apotek extends Model
{
    protected $table = 'apotek';

    protected $fillable = [
        'nama_apotek',
        'nama_pemilik',
        'alamat',
        'telepon',
        'email',
        'logo',
    ];
}