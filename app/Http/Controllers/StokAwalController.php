<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\BatchObat;
use Illuminate\Http\Request;

class StokAwalController extends Controller
{
    public function create()
    {
        $obat = Obat::orderBy('nama_obat')->get();

        return view('stok.awal', compact('obat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'obat_id' => 'required|exists:obat,id',
            'nomor_batch' => 'required|string|max:255',
            'tanggal_kedaluwarsa' => 'required|date|after_or_equal:today',
            'stok_awal' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:0',
        ]);

        BatchObat::create([
            'obat_id' => $validated['obat_id'],
            'detail_pembelian_id' => null,
            'nomor_batch' => $validated['nomor_batch'],
            'tanggal_kedaluwarsa' => $validated['tanggal_kedaluwarsa'],
            'stok_awal' => $validated['stok_awal'],
            'stok_sisa' => $validated['stok_awal'],
            'harga_beli' => $validated['harga_beli'],
        ]);

        return redirect()
            ->route('stok.index')
            ->with('success', 'Stok awal obat berhasil ditambahkan.');
    }
}