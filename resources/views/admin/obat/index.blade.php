<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-green-800">
            Kelola Data Obat
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-100 p-4 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="rounded-xl bg-white p-6 shadow">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Daftar Obat
                    </h3>

                    <a href="{{ route('admin.obat.create') }}"
                       class="rounded-lg bg-green-700 px-4 py-2 text-white hover:bg-green-800">
                        + Tambah Obat
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-green-700 text-white">
                            <tr>
                                <th class="px-4 py-3">No.</th>
                                <th class="px-4 py-3">Kode</th>
                                <th class="px-4 py-3">Nama Obat</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Satuan</th>
                                <th class="px-4 py-3">Harga Jual</th>
                                <th class="px-4 py-3">Resep</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($obat as $item)
                                <tr class="border-b">
                                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3">{{ $item->kode_obat }}</td>
                                    <td class="px-4 py-3">{{ $item->nama_obat }}</td>
                                    <td class="px-4 py-3">{{ $item->kategori?->nama_kategori ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $item->satuan?->nama_satuan ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $item->resep_dokter ? 'Ya' : 'Tidak' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('admin.obat.edit', $item) }}"
                                               class="rounded bg-blue-600 px-3 py-1 text-white">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('admin.obat.destroy', $item) }}"
                                                  onsubmit="return confirm('Hapus data obat ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="rounded bg-red-600 px-3 py-1 text-white">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada data obat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>