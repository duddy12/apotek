@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <div class="bg-white rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Input Stok Awal Obat
        </h1>

        <p class="text-gray-500 mb-6">
            Masukkan stok obat yang sudah tersedia di apotek.
        </p>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('stok.awal.store') }}" method="POST"
              class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium mb-1">Nama Obat</label>
                <select name="obat_id" required
                        class="w-full border rounded-lg p-2">
                    <option value="">-- Pilih Obat --</option>
                    @foreach ($obat as $item)
                        <option value="{{ $item->id }}"
                            {{ old('obat_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_obat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium mb-1">Nomor Batch</label>
                <input type="text" name="nomor_batch"
                       value="{{ old('nomor_batch') }}"
                       required class="w-full border rounded-lg p-2">
            </div>

            <div>
                <label class="block font-medium mb-1">Tanggal Kedaluwarsa</label>
                <input type="date" name="tanggal_kedaluwarsa"
                       value="{{ old('tanggal_kedaluwarsa') }}"
                       required class="w-full border rounded-lg p-2">
            </div>

            <div>
                <label class="block font-medium mb-1">Jumlah Stok Awal</label>
                <input type="number" name="stok_awal" min="1"
                       value="{{ old('stok_awal') }}"
                       required class="w-full border rounded-lg p-2">
            </div>

            <div>
                <label class="block font-medium mb-1">Harga Beli per Unit</label>
                <input type="number" name="harga_beli" min="0" step="0.01"
                       value="{{ old('harga_beli') }}"
                       required class="w-full border rounded-lg p-2">
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg">
                    Simpan Stok
                </button>

                <a href="{{ route('stok.index') }}"
                   class="bg-gray-200 text-gray-700 px-5 py-2 rounded-lg">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection