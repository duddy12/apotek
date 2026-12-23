@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-800">
        Stok Obat
        <a href="{{ route('stok.awal') }}"
   class="inline-flex items-center justify-center gap-2
          rounded-lg bg-green-600 px-4 py-2
          text-sm font-medium text-white shadow-sm
          hover:bg-green-700 transition">
    <span class="text-lg leading-none">+</span>
    Input Stok Awal
</a>
@if (session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-4">
        {{ session('success') }}
    </div>
@endif
    </h1>
    <p class="text-sm text-gray-500 mt-1 mb-6">
        Pantau stok dan tanggal kedaluwarsa setiap batch obat.
    </p>

    <form action="{{ route('stok.index') }}" method="GET"
          class="flex flex-wrap gap-2 mb-4">
        <input type="text" name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama obat atau nomor batch..."
               class="rounded-lg border-gray-300 w-full sm:w-80">

        <button type="submit"
                class="rounded-lg bg-green-600 px-4 py-2 text-white hover:bg-green-700">
            Cari
        </button>

        <a href="{{ route('stok.index') }}"
           class="rounded-lg bg-gray-200 px-4 py-2 text-gray-700">
            Reset
        </a>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-green-700 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left">No.</th>
                        <th class="px-4 py-3 text-left">Nama Obat</th>
                        <th class="px-4 py-3 text-left">Nomor Batch</th>
                        <th class="px-4 py-3 text-left">Kedaluwarsa</th>
                        <th class="px-4 py-3 text-right">Stok Awal</th>
                        <th class="px-4 py-3 text-right">Stok Sisa</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                    @forelse($stok as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                {{ $stok->firstItem() + $loop->index }}
                            </td>
                            <td class="px-4 py-3 font-medium">
                                {{ $item->nama_obat }}
                            </td>
                            <td class="px-4 py-3">{{ $item->nomor_batch }}</td>
                            <td class="px-4 py-3">
                                {{ \Carbon\Carbon::parse($item->tanggal_kedaluwarsa)->format('d-m-Y') }}
                            </td>
                            <td class="px-4 py-3 text-right">{{ $item->stok_awal }}</td>
                            <td class="px-4 py-3 text-right font-semibold">
                                {{ $item->stok_sisa }}
                            </td>
                            <td class="px-4 py-3">
                                @if(\Carbon\Carbon::parse($item->tanggal_kedaluwarsa)->lt(today()))
                                    <span class="rounded-full bg-red-100 px-2 py-1 text-red-800">
                                        Kedaluwarsa
                                    </span>
                                @elseif($item->stok_sisa <= 0)
                                    <span class="rounded-full bg-gray-100 px-2 py-1 text-gray-700">
                                        Habis
                                    </span>
                                @else
                                    <span class="rounded-full bg-green-100 px-2 py-1 text-green-800">
                                        Tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                Data stok tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($stok->hasPages())
            <div class="p-4 border-t border-gray-200">
                {{ $stok->links() }}
            </div>
        @endif
    </div>
</div>
@endsection