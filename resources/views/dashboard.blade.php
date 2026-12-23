<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-2xl text-green-900">
                Dashboard Apotek
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Sistem Informasi Manajemen Apotek
            </p>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Sambutan --}}
            <div class="bg-gradient-to-r from-green-800 to-green-600
                        rounded-2xl p-7 text-white shadow-lg mb-8">
                <p class="text-green-100 text-sm">
                    Selamat Datang,
                </p>

                <h1 class="text-3xl font-bold mt-1">
                    {{ Auth::user()->name }}
                </h1>

                <p class="mt-3 text-green-100">
                    @if(Auth::user()->isAdmin())
                        Anda login sebagai Administrator Apotek.
                    @else
                        Anda login sebagai Kasir Apotek.
                    @endif
                </p>
            </div>

            {{-- DASHBOARD ADMIN --}}
            @if(Auth::user()->isAdmin())

                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    Ringkasan Administrasi
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-600">
                        <p class="text-sm text-gray-500">Total Obat</p>
                        <h3 class="text-3xl font-bold text-green-800 mt-2">
                            {{ \App\Models\Obat::count() }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-2">Data obat terdaftar</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
                        <p class="text-sm text-gray-500">Kategori Obat</p>
                        <h3 class="text-3xl font-bold text-blue-700 mt-2">
                            {{ \App\Models\KategoriObat::count() }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-2">Kategori tersedia</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
                        <p class="text-sm text-gray-500">Total Supplier</p>
                        <h3 class="text-3xl font-bold text-yellow-700 mt-2">
                            {{ \App\Models\Supplier::count() }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-2">Supplier terdaftar</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
                        <p class="text-sm text-gray-500">Total Pembelian</p>
                        <h3 class="text-3xl font-bold text-purple-700 mt-2">
                            {{ \App\Models\Pembelian::count() }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-2">Transaksi pembelian</p>
                    </div>

                </div>

                <div class="mt-8 bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-bold text-gray-800 text-lg mb-2">
                        Panel Administrator
                    </h3>
                    <p class="text-gray-500 text-sm">
                        Gunakan panel ini untuk mengelola data obat,
                        kategori, satuan, supplier, pembelian, dan pengguna.
                    </p>
                </div>

            {{-- DASHBOARD KASIR --}}
            @elseif(Auth::user()->isKasir())

                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    Panel Kasir
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-600">
                        <p class="text-sm text-gray-500">Katalog Obat</p>
                        <h3 class="text-3xl font-bold text-green-800 mt-2">
                            {{ \App\Models\Obat::where('is_active', true)->count() }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-2">
                            Obat aktif tersedia
                        </p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
                        <p class="text-sm text-gray-500">Status Pengguna</p>
                        <h3 class="text-xl font-bold text-blue-700 mt-2">
                            Kasir Aktif
                        </h3>
                        <p class="text-xs text-gray-400 mt-2">
                            Anda sudah masuk ke sistem
                        </p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
                        <p class="text-sm text-gray-500">Layanan</p>
                        <h3 class="text-xl font-bold text-yellow-700 mt-2">
                            Penjualan
                        </h3>
                        <p class="text-xs text-gray-400 mt-2">
                            Modul transaksi akan dibuat berikutnya
                        </p>
                    </div>

                </div>

                <div class="mt-8 bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-bold text-gray-800 text-lg mb-2">
                        Selamat Bekerja!
                    </h3>
                    <p class="text-gray-500 text-sm">
                        Gunakan sistem Apotek untuk membantu pelayanan
                        penjualan obat kepada pelanggan.
                    </p>
                </div>

            @endif

        </div>
    </div>
</x-app-layout>