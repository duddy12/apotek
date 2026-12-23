@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Data Penjualan
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola transaksi penjualan dan stok keluar obat.
            </p>
        </div>

        <a href="{{ route('penjualan.create') }}"
           class="inline-flex items-center rounded-lg bg-green-600
                  px-4 py-2.5 text-sm font-semibold text-white
                  hover:bg-green-700 transition">
            + Penjualan Baru
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 border
                    border-green-200 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 rounded-lg bg-red-100 border
                    border-red-200 px-4 py-3 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-green-700 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm">No.</th>
                        <th class="px-4 py-3 text-left text-sm">Nomor Penjualan</th>
                        <th class="px-4 py-3 text-left text-sm">Tanggal</th>
                        <th class="px-4 py-3 text-left text-sm">Kasir</th>
                        <th class="px-4 py-3 text-left text-sm">Total</th>
                        <th class="px-4 py-3 text-left text-sm">Bayar</th>
                        <th class="px-4 py-3 text-left text-sm">Kembalian</th>
                        <th class="px-4 py-3 text-left text-sm">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse($penjualans as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $penjualans->firstItem() + $loop->index }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $item->nomor_penjualan }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($item->tanggal_penjualan)->format('d-m-Y H:i') }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $item->user?->name ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-sm font-medium text-gray-800 whitespace-nowrap">
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
                                Rp {{ number_format($item->bayar, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
                                Rp {{ number_format($item->kembalian, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3">
                                <a href="{{ route('penjualan.show', $item->id) }}"
                                   class="inline-flex items-center rounded-lg
                                          bg-green-600 px-3 py-2 text-sm
                                          font-semibold text-white hover:bg-green-700">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8"
                                class="px-4 py-10 text-center text-gray-500">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($penjualans->hasPages())
            <div class="p-4 border-t border-gray-200">
                {{ $penjualans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection