<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-green-800">
            Edit Kategori Obat
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4">
            <div class="rounded-xl bg-white p-6 shadow">

                <form method="POST"
                      action="{{ route('admin.kategori-obat.update', $kategori) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="nama_kategori" class="block font-medium">
                            Nama Kategori
                        </label>
                        <input type="text" id="nama_kategori" name="nama_kategori"
                               value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                               required class="mt-1 w-full rounded-lg border-gray-300">
                        @error('nama_kategori')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="block font-medium">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                                  class="mt-1 w-full rounded-lg border-gray-300">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="rounded-lg bg-green-700 px-4 py-2 text-white">
                            Update
                        </button>
                        <a href="{{ route('admin.kategori-obat.index') }}"
                           class="rounded-lg bg-gray-200 px-4 py-2 text-gray-800">
                            Kembali
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>