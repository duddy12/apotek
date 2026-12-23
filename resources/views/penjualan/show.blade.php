@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Detail Penjualan
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Rincian transaksi penjualan obat.
            </p>
        </div>

        <a href="{{ route('penjualan.index') }}"
           class="rounded-lg bg-gray-600 px-4 py-2.5 text-sm
                  font-semibold text-white hover:bg-gray-700">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="bg-green-700 px-6 py-4 rounded-t-xl">
            <h2 class="text-lg font-semibold text-white">
                Informasi Transaksi
            </h2>
        </div>

        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Nomor Penjualan</p>
                <p class="font-semibold text-gray-800">
                    {{ $penjualan->nomor_penjualan }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="font-semibold text-gray-800">
                    {{ \Carbon\Carbon::parse($penjualan->tanggal_penjualan)->format('d-m-Y H:i') }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Kasir</p>
                <p class="font-semibold text-gray-800">
                    {{ $penjualan->user?->name ?? '-' }}
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-green-700 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm">Obat</th>
                        <th class="px-4 py-3 text-left text-sm">Jumlah</th>
                        <th class="px-4 py-3 text-left text-sm">Harga Jual</th>
                        <th class="px-4 py-3 text-left text-sm">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($penjualan->details as $detail)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $detail->obat?->nama_obat ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $detail->jumlah }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-800">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-6 border-t border-gray-200 space-y-3">
            <div class="flex justify-between">
                <span class="text-gray-600">Total Harga</span>
                <span class="font-bold text-green-700">
                    Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Bayar</span>
                <span class="font-semibold text-gray-800">
                    Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Kembalian</span>
                <span class="font-semibold text-gray-800">
                    Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>
</div>
@endsection