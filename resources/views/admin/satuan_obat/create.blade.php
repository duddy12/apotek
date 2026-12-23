<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-green-800">
            Tambah Satuan Obat
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4">
            <div class="rounded-xl bg-white p-6 shadow">

                <form method="POST" action="{{ route('admin.satuan-obat.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="nama_satuan" class="block font-medium">
                            Nama Satuan
                        </label>
                        <input type="text" id="nama_satuan" name="nama_satuan"
                               value="{{ old('nama_satuan') }}" required
                               placeholder="Contoh: Tablet"
                               class="mt-1 w-full rounded-lg border-gray-300">
                        @error('nama_satuan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="singkatan" class="block font-medium">
                            Singkatan
                        </label>
                        <input type="text" id="singkatan" name="singkatan"
                               value="{{ old('singkatan') }}"
                               placeholder="Contoh: tab"
                               class="mt-1 w-full rounded-lg border-gray-300">
                        @error('singkatan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="rounded-lg bg-green-700 px-4 py-2 text-white">
                            Simpan
                        </button>
                        <a href="{{ route('admin.satuan-obat.index') }}"
                           class="rounded-lg bg-gray-200 px-4 py-2 text-gray-800">
                            Kembali
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>