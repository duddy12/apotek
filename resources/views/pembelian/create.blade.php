@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        Tambah Pembelian
    </h1>

    @if($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 border border-red-200
                    px-4 py-3 text-red-800">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form action="{{ route('pembelian.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Supplier
                    </label>
                    <select name="supplier_id"
                            class="w-full rounded-lg border-gray-300" required>
                        <option value="">Pilih Supplier</option>
                        @foreach($supplier as $s)
                            <option value="{{ $s->id }}"
                                @selected(old('supplier_id') == $s->id)>
                                {{ $s->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tanggal Pembelian
                    </label>
                    <input type="date" name="tanggal_pembelian"
                           value="{{ old('tanggal_pembelian', date('Y-m-d')) }}"
                           class="w-full rounded-lg border-gray-300" required>
                </div>
            </div>

            <h2 class="text-lg font-semibold text-gray-800 mb-3">
                Detail Obat
            </h2>

            <div class="overflow-x-auto border border-gray-200 rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-green-700 text-white">
                        <tr>
                            <th class="px-3 py-3 text-left text-sm">Obat</th>
                            <th class="px-3 py-3 text-left text-sm">Jumlah</th>
                            <th class="px-3 py-3 text-left text-sm">Harga Beli</th>
                            <th class="px-3 py-3 text-left text-sm">Nomor Batch</th>
                            <th class="px-3 py-3 text-left text-sm">Kedaluwarsa</th>
                            <th class="px-3 py-3 text-left text-sm">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="detail-obat" class="divide-y divide-gray-200"></tbody>
                </table>
            </div>

            <button type="button" id="tambah-obat"
                    class="mt-4 rounded-lg bg-blue-600 px-4 py-2
                           text-sm font-semibold text-white hover:bg-blue-700">
                + Tambah Obat
            </button>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Total Pembelian
                </label>
                <input type="text" id="total-harga" value="Rp 0"
                       class="w-full rounded-lg border-gray-300 bg-gray-100"
                       readonly>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Keterangan
                </label>
                <textarea name="keterangan" rows="3"
                          class="w-full rounded-lg border-gray-300">{{ old('keterangan') }}</textarea>
            </div>

            <div class="flex flex-wrap gap-3 mt-6">
                <button type="submit"
                        class="rounded-lg bg-green-600 px-4 py-2.5
                               text-sm font-semibold text-white hover:bg-green-700">
                    Simpan Pembelian
                </button>

                <a href="{{ route('pembelian.index') }}"
                   class="rounded-lg bg-gray-200 px-4 py-2.5
                          text-sm font-semibold text-gray-700 hover:bg-gray-300">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<template id="template-obat">
    <tr>
        <td class="p-2">
            <select data-field="obat_id"
                    class="w-full min-w-40 rounded-lg border-gray-300" required>
                <option value="">Pilih Obat</option>
                @foreach($obat as $o)
                    <option value="{{ $o->id }}">{{ $o->nama_obat }}</option>
                @endforeach
            </select>
        </td>
        <td class="p-2">
            <input data-field="jumlah" type="number" min="1" value="1"
                   class="w-20 rounded-lg border-gray-300" required>
        </td>
        <td class="p-2">
            <input data-field="harga_beli" type="number" min="0" step="0.01"
                   class="w-32 rounded-lg border-gray-300" required>
        </td>
        <td class="p-2">
            <input data-field="nomor_batch" type="text"
                   class="w-32 rounded-lg border-gray-300" required>
        </td>
        <td class="p-2">
            <input data-field="tanggal_kedaluwarsa" type="date"
                   class="rounded-lg border-gray-300" required>
        </td>
        <td class="p-2">
            <button type="button"
                    class="hapus-obat rounded-lg bg-red-600 px-3 py-2
                           text-sm text-white hover:bg-red-700">
                Hapus
            </button>
        </td>
    </tr>
</template>

<script>
    let indexItem = 0;
    const detail = document.getElementById('detail-obat');
    const template = document.getElementById('template-obat');

    function hitungTotal() {
        let total = 0;

        detail.querySelectorAll('tr').forEach(row => {
            const jumlah = Number(row.querySelector('[data-field="jumlah"]').value);
            const harga = Number(row.querySelector('[data-field="harga_beli"]').value);
            total += jumlah * harga;
        });

        document.getElementById('total-harga').value =
            new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(total);
    }

    function tambahObat() {
        const row = template.content.firstElementChild.cloneNode(true);

        row.querySelectorAll('[data-field]').forEach(input => {
            input.name = `items[${indexItem}][${input.dataset.field}]`;
        });

        row.querySelector('.hapus-obat').addEventListener('click', () => {
            if (detail.children.length > 1) {
                row.remove();
                hitungTotal();
            }
        });

        detail.appendChild(row);
        indexItem++;
        hitungTotal();
    }

    document.getElementById('tambah-obat')
        .addEventListener('click', tambahObat);

    detail.addEventListener('input', hitungTotal);

    tambahObat();
</script>
@endsection