<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\KategoriObat;
use App\Models\SatuanObat;
use App\Models\DetailPembelian;
use App\Models\BatchObat;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ObatController extends Controller
{
    public function index()
    {
        $obat = Obat::with(['kategori', 'satuan'])
            ->orderBy('nama_obat')
            ->get();

        return view('admin.obat.index', compact('obat'));
    }

    public function create()
    {
        $kategori = KategoriObat::orderBy('nama_kategori')->get();
        $satuan = SatuanObat::orderBy('nama_satuan')->get();

        return view('admin.obat.create', compact('kategori', 'satuan'));
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);

        $validated['resep_dokter'] = $request->boolean('resep_dokter');
        $validated['is_active'] = $request->boolean('is_active');

        Obat::create($validated);

        return redirect()->route('admin.obat.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        $kategori = KategoriObat::orderBy('nama_kategori')->get();
        $satuan = SatuanObat::orderBy('nama_satuan')->get();

        return view('admin.obat.edit', compact('obat', 'kategori', 'satuan'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $this->validasi($request, $obat);

        $validated['resep_dokter'] = $request->boolean('resep_dokter');
        $validated['is_active'] = $request->boolean('is_active');

        $obat->update($validated);

        return redirect()->route('admin.obat.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        if (
            DetailPembelian::where('obat_id', $obat->id)->exists() ||
            BatchObat::where('obat_id', $obat->id)->exists()
        ) {
            return redirect()->route('admin.obat.index')
                ->with('error', 'Obat sudah memiliki riwayat pembelian atau batch. Nonaktifkan obat melalui menu Edit.');
        }

        $obat->delete();

        return redirect()->route('admin.obat.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }

    private function validasi(Request $request, ?Obat $obat = null): array
    {
        $kodeUnik = Rule::unique('obat', 'kode_obat');

        if ($obat) {
            $kodeUnik->ignore($obat->id);
        }

        return $request->validate([
            'kode_obat' => ['required', 'string', 'max:255', $kodeUnik],
            'nama_obat' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_obat,id',
            'satuan_id' => 'required|exists:satuan_obat,id',
            'deskripsi' => 'nullable|string',
            'harga_jual' => 'required|numeric|min:0',
            'resep_dokter' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);
    }
}