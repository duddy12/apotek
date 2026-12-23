<?php

namespace App\Http\Controllers;

use App\Models\BatchObat;
use App\Models\Obat;
use Illuminate\Http\Request;

class StokObatController extends Controller
{
    public function index(Request $request)
    {
        $query = BatchObat::query()
            ->select('batch_obat.*', 'obat.nama_obat')
            ->join('obat', 'obat.id', '=', 'batch_obat.obat_id');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('obat.nama_obat', 'like', "%{$search}%")
                  ->orWhere('batch_obat.nomor_batch', 'like', "%{$search}%");
            });
        }

        $stok = $query
            ->orderBy('batch_obat.tanggal_kedaluwarsa')
            ->orderBy('obat.nama_obat')
            ->paginate(10)
            ->withQueryString();

        return view('stok.index', compact('stok'));
    }
}