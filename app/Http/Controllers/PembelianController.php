<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\DetailPembelian;
use App\Models\BatchObat;
use App\Models\Supplier;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PembelianController extends Controller
{
    public function index()
    {
        $pembelian = Pembelian::orderByDesc('id')->paginate(10);

        return view('pembelian.index', compact('pembelian'));
    }

    public function create()
    {
        $supplier = Supplier::orderBy('id')->get();
        $obat = Obat::orderBy('id')->get();

        return view('pembelian.create', compact('supplier', 'obat'));
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:supplier,id',
            'tanggal_pembelian' => 'required|date',
            'keterangan' => 'nullable|string',

            'items' => 'required|array|min:1',
            'items.*.obat_id' => 'required|exists:obat,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.harga_beli' => 'required|numeric|min:0|decimal:0,2',
            'items.*.nomor_batch' => 'required|string|max:255',
            'items.*.tanggal_kedaluwarsa' => 'required|date|after:tanggal_pembelian',
        ]);

        DB::transaction(function () use ($validated) {
            $pembelian = Pembelian::create([
                'nomor_pembelian' => 'PB-' . Str::ulid(),
                'supplier_id' => $validated['supplier_id'],
                'user_id' => Auth::id(),
                'tanggal_pembelian' => $validated['tanggal_pembelian'],
                'total_harga' => 0,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $total = 0;

            foreach ($validated['items'] as $item) {
                $subtotal = round(
                    $item['jumlah'] * $item['harga_beli'],
                    2
                );

                $detail = DetailPembelian::create([
                    'pembelian_id' => $pembelian->id,
                    'obat_id' => $item['obat_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_beli' => $item['harga_beli'],
                    'subtotal' => $subtotal,
                ]);

                BatchObat::create([
                    'obat_id' => $item['obat_id'],
                    'detail_pembelian_id' => $detail->id,
                    'nomor_batch' => $item['nomor_batch'],
                    'tanggal_kedaluwarsa' => $item['tanggal_kedaluwarsa'],
                    'stok_awal' => $item['jumlah'],
                    'stok_sisa' => $item['jumlah'],
                    'harga_beli' => $item['harga_beli'],
                ]);

                $total += $subtotal;
            }

            $pembelian->update([
                'total_harga' => $total,
            ]);
        });

        return redirect()
            ->route('pembelian.index')
            ->with('success', 'Transaksi pembelian berhasil disimpan.');
    }

    public function cetak($id)
{
    $pembelian = Pembelian::findOrFail($id);

    $supplier = Supplier::findOrFail(
        $pembelian->supplier_id
    );

    $detail = DetailPembelian::where('pembelian_id', $id)
        ->get();

    $obat = Obat::whereIn('id', $detail->pluck('obat_id'))
        ->get()
        ->keyBy('id');

    $batch = BatchObat::whereIn(
        'detail_pembelian_id',
        $detail->pluck('id')
    )->get()->keyBy('detail_pembelian_id');

    return view('pembelian.cetak', compact(
        'pembelian',
        'supplier',
        'detail',
        'obat',
        'batch'
    ));
}
public function destroy($id)
{
    abort_unless(Auth::user()->role === 'admin', 403);

    try {
        DB::transaction(function () use ($id) {
            $pembelian = Pembelian::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $detailIds = DetailPembelian::where(
                'pembelian_id',
                $pembelian->id
            )->pluck('id');

            $batch = BatchObat::whereIn(
                'detail_pembelian_id',
                $detailIds
            )->lockForUpdate()->get();

            foreach ($batch as $b) {
                if ((int) $b->stok_sisa !== (int) $b->stok_awal) {
                    throw new \DomainException(
                        'Pembelian tidak dapat dihapus karena stok batch sudah berubah.'
                    );
                }
            }

            BatchObat::whereIn('detail_pembelian_id', $detailIds)
                ->delete();

            DetailPembelian::where('pembelian_id', $pembelian->id)
                ->delete();

            $pembelian->delete();
        });

        return redirect()->route('pembelian.index')
            ->with('success', 'Data pembelian berhasil dihapus.');
    } catch (\DomainException $e) {
        return redirect()->route('pembelian.index')
            ->with('error', $e->getMessage());
    }
}
public function show($id)
{
    $pembelian = Pembelian::findOrFail($id);

    $supplier = Supplier::findOrFail(
        $pembelian->supplier_id
    );

    $detail = DetailPembelian::where(
        'pembelian_id',
        $pembelian->id
    )->get();

    $obat = Obat::whereIn('id', $detail->pluck('obat_id'))
        ->get()
        ->keyBy('id');

    $batch = BatchObat::whereIn(
        'detail_pembelian_id',
        $detail->pluck('id')
    )->get()->groupBy('detail_pembelian_id');

    return view('pembelian.show', compact(
        'pembelian',
        'supplier',
        'detail',
        'obat',
        'batch'
    ));
}
}