<?php

namespace App\Http\Controllers;

use App\Models\SatuanObat;
use App\Models\Obat;
use Illuminate\Http\Request;

class SatuanObatController extends Controller
{
    public function index()
    {
        $satuan = SatuanObat::orderBy('nama_satuan')->get();

        return view('admin.satuan_obat.index', compact('satuan'));
    }

    public function create()
    {
        return view('admin.satuan_obat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_satuan' => 'required|string|max:255|unique:satuan_obat,nama_satuan',
            'singkatan' => 'nullable|string|max:50',
        ]);

        SatuanObat::create($validated);

        return redirect()->route('admin.satuan-obat.index')
            ->with('success', 'Satuan obat berhasil ditambahkan.');
    }

    public function edit(SatuanObat $satuanObat)
    {
        return view('admin.satuan_obat.edit', [
            'satuan' => $satuanObat,
        ]);
    }

    public function update(Request $request, SatuanObat $satuanObat)
    {
        $validated = $request->validate([
            'nama_satuan' => 'required|string|max:255|unique:satuan_obat,nama_satuan,'.$satuanObat->id,
            'singkatan' => 'nullable|string|max:50',
        ]);

        $satuanObat->update($validated);

        return redirect()->route('admin.satuan-obat.index')
            ->with('success', 'Satuan obat berhasil diperbarui.');
    }

    public function destroy(SatuanObat $satuanObat)
    {
        if (Obat::where('satuan_id', $satuanObat->id)->exists()) {
            return redirect()->route('admin.satuan-obat.index')
                ->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh data obat.');
        }

        $satuanObat->delete();

        return redirect()->route('admin.satuan-obat.index')
            ->with('success', 'Satuan obat berhasil dihapus.');
    }
}