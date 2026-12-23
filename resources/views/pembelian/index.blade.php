@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Data Pembelian
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola transaksi pembelian dan stok masuk obat.
            </p>
        </div>

        <a href="{{ route('pembelian.create') }}"
           class="inline-flex items-center rounded-lg bg-green-600
                  px-4 py-2.5 text-sm font-semibold text-white
                  hover:bg-green-700 transition">
            + Tambah Pembelian
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 border
                    border-green-200 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
    <div class="mb-4 rounded-lg border border-red-200
                bg-red-100 px-4 py-3 text-red-800">
        {{ session('error') }}
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-green-700 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm">No.</th>
                        <th class="px-4 py-3 text-left text-sm">Nomor Pembelian</th>
                        <th class="px-4 py-3 text-left text-sm">Tanggal</th>
                        <th class="px-4 py-3 text-left text-sm">Supplier</th>
                        <th class="px-4 py-3 text-left text-sm">Total Harga</th>
                        <th class="px-4 py-3 text-left text-sm">Cetak</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse($pembelian as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $pembelian->firstItem() + $loop->index }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $item->nomor_pembelian }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ \Carbon\Carbon::parse($item->tanggal_pembelian)->format('d-m-Y') }}
                                {{ $item->created_at?->format('H:i:s') ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ \App\Models\Supplier::find($item->supplier_id)?->nama_supplier ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-800">
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                            <a href="{{ route('pembelian.cetak', $item->id) }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center rounded-lg
                                bg-blue-600 px-3 py-2 text-sm font-semibold
                                text-white hover:bg-blue-700">
                                    Cetak Struk
                                </a>
                                @if(auth()->user()->role === 'admin')
                                <form action="{{ route('pembelian.destroy', $item->id) }}"
                                method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Yakin ingin menghapus pembelian beserta batch stoknya?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                class="rounded-lg bg-red-600 px-3 py-2 text-sm
                                font-semibold text-white hover:bg-red-700">
                                Hapus
                                </button>
                                </form>
                                @endif
                                <a href="{{ route('pembelian.show', $item->id) }}"
                            class="inline-flex items-center rounded-lg
                            bg-green-600 px-3 py-2 text-sm font-semibold
                            text-white hover:bg-green-700">
                            Detail
                            </a>
                            </td>
                            
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="px-4 py-10 text-center text-gray-500">
                                Belum ada transaksi pembelian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pembelian->hasPages())
            <div class="p-4 border-t border-gray-200">
                {{ $pembelian->links() }}
            </div>
        @endif
    </div>
</div>
@endsection