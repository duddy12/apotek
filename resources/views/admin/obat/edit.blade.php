<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-green-800">
            Edit Obat
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4">
            <div class="rounded-xl bg-white p-6 shadow">
                <form method="POST"
                      action="{{ route('admin.obat.update', $obat) }}">
                    @csrf
                    @method('PUT')

                    @include('admin.obat.form')

                    <div class="flex gap-2">
                        <button type="submit"
                                class="rounded-lg bg-green-700 px-4 py-2 text-white">
                            Update
                        </button>
                        <a href="{{ route('admin.obat.index') }}"
                           class="rounded-lg bg-gray-200 px-4 py-2 text-gray-800">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>