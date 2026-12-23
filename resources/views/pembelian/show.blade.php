@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Detail Pembelian
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Informasi dan rincian transaksi pembelian obat.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pembelian.index') }}"
               class="rounded-lg bg-gray-200 px-4 py-2
                      text-sm font-semibold text-gray-700 hover:bg-gray-300">
                Kembali
            </a>

            <a href="{{ route('pembelian.cetak', $pembelian->id) }}"
               target="_blank" rel="noopener"
               class="rounded-lg bg-blue-600 px-4 py-2
                      text-sm font-semibold text-white hover:bg-blue-700">
                Cetak Struk
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">
            Informasi Transaksi
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Nomor Pembelian</p>
                <p class="font-medium text-gray-800 break-all">
                    {{ $pembelian->nomor_pembelian }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Supplier</p>
                <p class="font-medium text-gray-800">
                    {{ $supplier->nama_supplier }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Pembelian</p>
                <p class="font-medium text-gray-800">
                    {{ \Carbon\Carbon::parse($pembelian->tanggal_pembelian)->format('d-m-Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Jam Transaksi</p>
                <p class="font-medium text-gray-800">
                    {{ $pembelian->created_at?->format('H:i:s') ?? '-' }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Keterangan</p>
                <p class="text-gray-800">
                    {{ $pembelian->keterangan ?: '-' }}
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-5">
            <h2 class="text-lg font-semibold text-gray-800">
                Rincian Obat
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-green-700 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm">No.</th>
                        <th class="px-4 py-3 text-left text-sm">Obat</th>
                        <th class="px-4 py-3 text-left text-sm">Batch</th>
                        <th class="px-4 py-3 text-left text-sm">Kedaluwarsa</th>
                        <th class="px-4 py-3 text-right text-sm">Jumlah</th>
                        <th class="px-4 py-3 text-right text-sm">Harga Beli</th>
                        <th class="px-4 py-3 text-right text-sm">Subtotal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse($detail as $d)
                        <tr class="hover:bg-gray-50 text-sm text-gray-700">
                            <td class="px-4 py-3">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-3 font-medium">
                                {{ $obat->get($d->obat_id)?->nama_obat ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                @forelse($batch->get($d->id, collect()) as $b)
                                    <div>{{ $b->nomor_batch }}</div>
                                @empty
                                    -
                                @endforelse
                            </td>

                            <td class="px-4 py-3">
                                @forelse($batch->get($d->id, collect()) as $b)
                                    <div>
                                        {{ \Carbon\Carbon::parse($b->tanggal_kedaluwarsa)->format('d-m-Y') }}
                                    </div>
                                @empty
                                    -
                                @endforelse
                            </td>

                            <td class="px-4 py-3 text-right">
                                {{ $d->jumlah }}
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                Rp {{ number_format($d->harga_beli, 2, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                Rp {{ number_format($d->subtotal, 2, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                Tidak ada detail pembelian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 p-5 text-right">
            <p class="text-sm text-gray-500">Total Pembelian</p>
            <p class="text-xl font-bold text-green-700">
                Rp {{ number_format($pembelian->total_harga, 2, ',', '.') }}
            </p>
        </div>
    </div>
</div>
@endsection