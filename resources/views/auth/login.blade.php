<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Apotek</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">

    <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">

        <div class="w-full max-w-6xl bg-white rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-2">

            <!-- PANEL IDENTITAS APOTEK -->
            <div class="relative flex flex-col justify-between bg-gradient-to-br from-green-900 via-green-800 to-emerald-700 p-7 sm:p-10 lg:p-12 text-white overflow-hidden min-h-[250px] lg:min-h-[650px]">

                <!-- Dekorasi Background -->
                <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-white/5"></div>

                <div class="absolute -bottom-32 -left-24 w-80 h-80 rounded-full bg-white/5"></div>

                <!-- LOGO -->
                <div class="relative z-10 flex items-center gap-3">

                    <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center shadow-lg shrink-0">

                        <svg class="w-7 h-7 text-green-800"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2.5"
                                d="M12 5v14M5 12h14"/>

                        </svg>

                    </div>

                    <div>
                        <h1 class="text-2xl font-bold tracking-wide">
                            APOTEK
                        </h1>

                        <p class="text-xs text-green-100 tracking-widest">
                            PHARMACY MANAGEMENT
                        </p>
                    </div>

                </div>

                <!-- INFORMASI APLIKASI -->
                <div class="relative z-10 max-w-md mt-8 lg:mt-0">

                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 text-sm mb-5">

                        <span class="w-2 h-2 rounded-full bg-green-300"></span>

                        Sistem Informasi Apotek

                    </div>

                    <h2 class="text-3xl sm:text-4xl xl:text-5xl font-bold leading-tight mb-5">

                        Kelola Apotek Lebih Mudah dan Efisien.

                    </h2>

                    <p class="text-green-100 text-sm sm:text-base leading-relaxed">

                        Satu sistem untuk mengelola persediaan obat,
                        transaksi pembelian, penjualan, dan laporan
                        operasional apotek.

                    </p>

                    <!-- FITUR -->
                    <div class="mt-8 space-y-4 hidden sm:block">

                        <div class="flex items-center gap-4">

                            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shrink-0">

                                <svg class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12l2 2 4-4m5-3v6a9 9 0 11-18 0V7l9-4 9 4z"/>

                                </svg>

                            </div>

                            <span class="text-sm text-green-50">
                                Pengelolaan stok obat lebih terkontrol
                            </span>

                        </div>

                        <div class="flex items-center gap-4">

                            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shrink-0">

                                <svg class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M3 3v18h18M8 15l4-4 4 4 5-7"/>

                                </svg>

                            </div>

                            <span class="text-sm text-green-50">
                                Transaksi tercatat secara terstruktur
                            </span>

                        </div>

                    </div>

                </div>

                <!-- COPYRIGHT -->
                <div class="relative z-10 mt-8 lg:mt-0 text-xs text-green-200">

                    © {{ date('Y') }} Sistem Informasi Manajemen Apotek

                </div>

            </div>


            <!-- PANEL FORM LOGIN -->
            <div class="flex items-center justify-center px-6 py-12 sm:px-10 lg:px-14 xl:px-16">

                <div class="w-full max-w-md mx-auto">

                    <!-- JUDUL LOGIN -->
                    <div class="mb-8">

                        <p class="text-sm font-semibold text-green-700 mb-3 tracking-wider">

                            SELAMAT DATANG

                        </p>

                        <h2 class="text-3xl font-bold text-gray-900">

                            Masuk ke Akun

                        </h2>

                        <p class="text-gray-500 mt-3 text-sm leading-relaxed">

                            Silakan masuk menggunakan akun Anda untuk
                            mengakses sistem manajemen apotek.

                        </p>

                    </div>


                    <!-- STATUS LOGIN -->
                    <x-auth-session-status
                        class="mb-5"
                        :status="session('status')"
                    />


                    <!-- FORM LOGIN -->
                    <form method="POST" action="{{ route('login') }}" class="space-y-5">

                        @csrf

                        <!-- EMAIL -->
                        <div>

                            <label for="email"
                                class="block text-sm font-semibold text-gray-700 mb-2">

                                Alamat Email

                            </label>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="nama@email.com"

                                class="block w-full box-border px-4 py-3.5 rounded-xl border border-gray-200 bg-gray-50 text-gray-800 placeholder-gray-400 focus:bg-white focus:border-green-600 focus:ring-4 focus:ring-green-100 transition duration-200"
                            >

                            <x-input-error
                                :messages="$errors->get('email')"
                                class="mt-2"
                            />

                        </div>


                        <!-- PASSWORD -->
                        <div>

                            <div class="flex items-center justify-between mb-2">

                                <label for="password"
                                    class="block text-sm font-semibold text-gray-700">

                                    Password

                                </label>

                                @if (Route::has('password.request'))

                                    <a href="{{ route('password.request') }}"
                                        class="text-xs font-semibold text-green-700 hover:text-green-900">

                                        Lupa Password?

                                    </a>

                                @endif

                            </div>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"

                                class="block w-full box-border px-4 py-3.5 rounded-xl border border-gray-200 bg-gray-50 text-gray-800 placeholder-gray-400 focus:bg-white focus:border-green-600 focus:ring-4 focus:ring-green-100 transition duration-200"
                            >

                            <x-input-error
                                :messages="$errors->get('password')"
                                class="mt-2"
                            />

                        </div>


                        <!-- REMEMBER ME -->
                        <div class="flex items-center">

                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"

                                class="w-4 h-4 rounded border-gray-300 text-green-700 focus:ring-green-600"
                            >

                            <label for="remember_me"
                                class="ms-2 text-sm text-gray-600">

                                Ingat saya

                            </label>

                        </div>


                        <!-- BUTTON LOGIN -->
                        <button
                            type="submit"

                            class="w-full flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl bg-green-800 hover:bg-green-900 text-white font-semibold shadow-lg shadow-green-900/20 transition duration-200 focus:outline-none focus:ring-4 focus:ring-green-200"
                        >

                            Masuk ke Sistem

                            <svg class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"/>

                            </svg>

                        </button>

                    </form>


                    <!-- FOOTER -->
                    <div class="mt-10 pt-6 border-t border-gray-100 text-center">

                        <p class="text-xs text-gray-400">

                            Sistem Informasi Manajemen Apotek

                        </p>

                        <p class="text-xs text-gray-400 mt-1">

                            © {{ date('Y') }} All Rights Reserved.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>