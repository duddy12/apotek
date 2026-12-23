@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Transaksi Penjualan
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Input penjualan obat kepada pelanggan.
            </p>
        </div>

        <a href="{{ route('penjualan.index') }}"
           class="rounded-lg bg-gray-600 px-4 py-2.5 text-sm
                  font-semibold text-white hover:bg-gray-700">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-lg border border-red-200
                    bg-red-100 px-4 py-3 text-red-800">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="bg-green-700 px-6 py-4 rounded-t-xl">
            <h2 class="text-lg font-semibold text-white">
                Input Penjualan
            </h2>
        </div>

        <form action="{{ route('penjualan.store') }}"
              method="POST" class="p-6 space-y-5">
            @csrf

            <div>
                <label for="obat_id"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Pilih Obat
                </label>
                <select name="obat_id" id="obat_id" required
                        class="w-full rounded-lg border-gray-300
                               focus:border-green-500 focus:ring-green-500">
                    <option value="">-- Pilih Obat --</option>

                    @foreach($obats as $obat)
                        <option value="{{ $obat->id }}"
                                data-harga="{{ $obat->harga_jual }}"
                                {{ old('obat_id') == $obat->id ? 'selected' : '' }}>
                            {{ $obat->nama_obat }}
                            - Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="harga_jual"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Harga Jual
                </label>
                <input type="text" id="harga_jual" readonly
                       class="w-full rounded-lg border-gray-300 bg-gray-100">
            </div>

            <div>
                <label for="jumlah"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Jumlah (pcs)
                </label>
                <input type="number" name="jumlah" id="jumlah"
                       min="1" value="{{ old('jumlah', 1) }}" required
                       class="w-full rounded-lg border-gray-300
                              focus:border-green-500 focus:ring-green-500">
            </div>

            <div>
                <label for="total_harga"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Total Harga
                </label>
                <input type="text" id="total_harga" readonly
                       class="w-full rounded-lg border-green-200 bg-green-50
                              font-bold text-green-800">
            </div>

            <div>
                <label for="bayar"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Uang Bayar
                </label>
                <input type="number" name="bayar" id="bayar"
                       min="0" step="0.01" value="{{ old('bayar') }}" required
                       class="w-full rounded-lg border-gray-300
                              focus:border-green-500 focus:ring-green-500">
            </div>

            <div>
                <label for="kembalian"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Kembalian
                </label>
                <input type="text" id="kembalian" readonly
                       class="w-full rounded-lg border-gray-300 bg-gray-100">
            </div>

            <div class="flex justify-end border-t border-gray-200 pt-4">
                <button type="submit"
                        class="rounded-lg bg-green-600 px-5 py-2.5
                               text-sm font-semibold text-white
                               hover:bg-green-700 transition">
                    Simpan Penjualan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const obat = document.getElementById('obat_id');
    const jumlah = document.getElementById('jumlah');
    const bayar = document.getElementById('bayar');

    function rupiah(nominal) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 2
        }).format(nominal);
    }

    function hitungTransaksi() {
        const harga = Number(obat.selectedOptions[0]?.dataset.harga || 0);
        const qty = Number(jumlah.value || 0);
        const uang = Number(bayar.value || 0);
        const total = harga * qty;

        document.getElementById('harga_jual').value = rupiah(harga);
        document.getElementById('total_harga').value = rupiah(total);
        document.getElementById('kembalian').value =
            rupiah(Math.max(0, uang - total));
    }

    obat.addEventListener('change', hitungTransaksi);
    jumlah.addEventListener('input', hitungTransaksi);
    bayar.addEventListener('input', hitungTransaksi);

    hitungTransaksi();
</script>
@endsection