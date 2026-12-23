<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-green-800">
            Edit Supplier
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4">
            <div class="rounded-xl bg-white p-6 shadow">

                <form method="POST"
                      action="{{ route('admin.supplier.update', $supplier) }}">
                    @csrf
                    @method('PUT')

                    @foreach ([
                        'kode_supplier' => 'Kode Supplier',
                        'nama_supplier' => 'Nama Supplier',
                        'nama_kontak' => 'Nama Kontak',
                        'telepon' => 'Nomor Telepon',
                        'email' => 'Email',
                    ] as $field => $label)
                        <div class="mb-4">
                            <label for="{{ $field }}" class="block font-medium">
                                {{ $label }}
                            </label>
                            <input type="{{ $field === 'email' ? 'email' : 'text' }}"
                                   id="{{ $field }}" name="{{ $field }}"
                                   value="{{ old($field, $supplier->$field) }}"
                                   @required(in_array($field, ['kode_supplier', 'nama_supplier']))
                                   class="mt-1 w-full rounded-lg border-gray-300">
                            @error($field)
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div class="mb-4">
                        <label for="alamat" class="block font-medium">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3"
                                  class="mt-1 w-full rounded-lg border-gray-300">{{ old('alamat', $supplier->alamat) }}</textarea>
                        @error('alamat')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="rounded-lg bg-green-700 px-4 py-2 text-white">
                            Update
                        </button>
                        <a href="{{ route('admin.supplier.index') }}"
                           class="rounded-lg bg-gray-200 px-4 py-2 text-gray-800">
                            Kembali
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>