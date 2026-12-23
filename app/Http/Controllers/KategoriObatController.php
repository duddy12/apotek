<?php

namespace App\Http\Controllers;

use App\Models\KategoriObat;
use App\Models\Obat;
use Illuminate\Http\Request;

class KategoriObatController extends Controller
{
    public function index()
    {
        $kategori = KategoriObat::orderBy('nama_kategori')->get();

        return view('admin.kategori_obat.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori_obat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_obat,nama_kategori',
            'deskripsi' => 'nullable|string',
        ]);

        KategoriObat::create($validated);

        return redirect()->route('admin.kategori-obat.index')
            ->with('success', 'Kategori obat berhasil ditambahkan.');
    }

    public function edit(KategoriObat $kategoriObat)
    {
        return view('admin.kategori_obat.edit', [
            'kategori' => $kategoriObat,
        ]);
    }

    public function update(Request $request, KategoriObat $kategoriObat)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_obat,nama_kategori,'.$kategoriObat->id,
            'deskripsi' => 'nullable|string',
        ]);

        $kategoriObat->update($validated);

        return redirect()->route('admin.kategori-obat.index')
            ->with('success', 'Kategori obat berhasil diperbarui.');
    }

    public function destroy(KategoriObat $kategoriObat)
    {
        if (Obat::where('kategori_id', $kategoriObat->id)->exists()) {
            return redirect()->route('admin.kategori-obat.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data obat.');
        }

        $kategoriObat->delete();

        return redirect()->route('admin.kategori-obat.index')
            ->with('success', 'Kategori obat berhasil dihapus.');
    }
}