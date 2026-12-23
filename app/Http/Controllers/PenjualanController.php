<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\BatchObat;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with('user')
            ->latest()
            ->paginate(10);

        return view('penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        $obats = Obat::where('is_active', 1)
            ->orderBy('nama_obat')
            ->get();

        return view('penjualan.create', compact('obats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|exists:obat,id',
            'jumlah' => 'required|integer|min:1',
            'bayar' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $obat = Obat::where('is_active', 1)
                ->findOrFail($request->obat_id);

            $jumlah = (int) $request->jumlah;
            $harga = $obat->harga_jual;
            $total = $jumlah * $harga;

            if ($request->bayar < $total) {
                throw ValidationException::withMessages([
                    'bayar' => 'Uang pembayaran tidak mencukupi.',
                ]);
            }

            // Dahulukan batch yang paling cepat kedaluwarsa.
            $batches = BatchObat::where('obat_id', $obat->id)
                ->where('stok_sisa', '>', 0)
                ->whereDate('tanggal_kedaluwarsa', '>=', today())
                ->orderBy('tanggal_kedaluwarsa')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($batches->sum('stok_sisa') < $jumlah) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok obat tidak mencukupi.',
                ]);
            }

            $penjualan = Penjualan::create([
                'nomor_penjualan' => 'PJ-' . now()->format('YmdHisv'),
                'user_id' => Auth::id(),
                'tanggal_penjualan' => now(),
                'total_harga' => $total,
                'bayar' => $request->bayar,
                'kembalian' => $request->bayar - $total,
            ]);

            $sisa = $jumlah;

            foreach ($batches as $batch) {
                if ($sisa <= 0) {
                    break;
                }

                $ambil = min($sisa, $batch->stok_sisa);

                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'obat_id' => $obat->id,
                    'batch_obat_id' => $batch->id,
                    'jumlah' => $ambil,
                    'harga_jual' => $harga,
                    'subtotal' => $ambil * $harga,
                ]);

                $batch->decrement('stok_sisa', $ambil);

                $sisa -= $ambil;
            }
        });

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Penjualan berhasil. Stok obat telah berkurang.');
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load('user', 'details.obat');

        return view('penjualan.show', compact('penjualan'));
    }
}