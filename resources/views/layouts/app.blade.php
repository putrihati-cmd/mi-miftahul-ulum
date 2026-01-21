<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description"
        content="MI Miftahul Ulum Tegalsari - Madrasah Ibtidaiyah dengan pendidikan Qurani dan prestasi unggul">

    <title>@yield('title', 'Beranda') - MI Miftahul Ulum Tegalsari</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-white text-gray-900 antialiased">
    <!-- Header Navigation -->
    <header class="bg-white shadow-sm sticky top-0 z-50" x-data="{ mobileOpen: false, dropdownOpen: null }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-lg flex items-center justify-center text-white font-bold text-lg">
                        MI
                    </div>
                    <div class="hidden sm:block">
                        <div class="font-bold text-gray-900">MI Miftahul Ulum</div>
                        <div class="text-xs text-gray-500">Tegalsari</div>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-1">
                    <a href="{{ route('home') }}"
                        class="px-3 py-2 text-sm font-medium {{ request()->routeIs('home') ? 'text-emerald-600' : 'text-gray-700 hover:text-emerald-600' }}">
                        Beranda
                    </a>

                    <!-- Profil Dropdown -->
                    <div class="relative" @mouseenter="dropdownOpen = 'profil'" @mouseleave="dropdownOpen = null">
                        <button
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-emerald-600 inline-flex items-center gap-1">
                            Profil
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="dropdownOpen === 'profil'" x-transition
                            class="absolute left-0 mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2">
                            <a href="{{ route('profil') }}"
                                class="block px-4 py-2 text-sm hover:bg-emerald-50 hover:text-emerald-600">Tentang
                                Kami</a>
                            <a href="{{ route('visi-misi') }}"
                                class="block px-4 py-2 text-sm hover:bg-emerald-50 hover:text-emerald-600">Visi &
                                Misi</a>
                            <a href="{{ route('guru-staff.index') }}"
                                class="block px-4 py-2 text-sm hover:bg-emerald-50 hover:text-emerald-600">Guru &
                                Staff</a>
                        </div>
                    </div>

                    <!-- Akademik Dropdown -->
                    <div class="relative" @mouseenter="dropdownOpen = 'akademik'" @mouseleave="dropdownOpen = null">
                        <button
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-emerald-600 inline-flex items-center gap-1">
                            Akademik
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="dropdownOpen === 'akademik'" x-transition
                            class="absolute left-0 mt-1 w-52 bg-white rounded-lg shadow-lg border border-gray-200 py-2">
                            <a href="{{ route('kurikulum.index') }}"
                                class="block px-4 py-2 text-sm hover:bg-emerald-50 hover:text-emerald-600">Struktur
                                Kurikulum</a>
                            <a href="{{ route('kurikulum.calendar') }}"
                                class="block px-4 py-2 text-sm hover:bg-emerald-50 hover:text-emerald-600">Kalender
                                Akademik</a>
                            <a href="{{ route('kurikulum.documents') }}"
                                class="block px-4 py-2 text-sm hover:bg-emerald-50 hover:text-emerald-600">Dokumen
                                Kurikulum</a>
                        </div>
                    </div>

                    <!-- Aktivitas Dropdown -->
                    <div class="relative" @mouseenter="dropdownOpen = 'aktivitas'" @mouseleave="dropdownOpen = null">
                        <button
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-emerald-600 inline-flex items-center gap-1">
                            Aktivitas
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="dropdownOpen === 'aktivitas'" x-transition
                            class="absolute left-0 mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2">
                            <a href="{{ route('galeri.index') }}"
                                class="block px-4 py-2 text-sm hover:bg-emerald-50 hover:text-emerald-600">Galeri</a>
                            <a href="{{ route('prestasi.index') }}"
                                class="block px-4 py-2 text-sm hover:bg-emerald-50 hover:text-emerald-600">Prestasi</a>
                            <a href="{{ route('ekskul.index') }}"
                                class="block px-4 py-2 text-sm hover:bg-emerald-50 hover:text-emerald-600">Ekstrakurikuler</a>
                            <a href="{{ route('cerita.index') }}"
                                class="block px-4 py-2 text-sm hover:bg-emerald-50 hover:text-emerald-600">Cerita</a>
                        </div>
                    </div>

                    <a href="{{ route('pengumuman.index') }}"
                        class="px-3 py-2 text-sm font-medium {{ request()->routeIs('pengumuman.*') ? 'text-emerald-600' : 'text-gray-700 hover:text-emerald-600' }}">
                        Pengumuman
                    </a>

                    <a href="{{ route('kontak') }}"
                        class="px-3 py-2 text-sm font-medium {{ request()->routeIs('kontak') ? 'text-emerald-600' : 'text-gray-700 hover:text-emerald-600' }}">
                        Kontak
                    </a>
                </nav>

                <!-- Right Side -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('ppdb') }}"
                        class="hidden sm:inline-flex items-center gap-2 bg-yellow-500 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-yellow-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        PPDB
                    </a>

                    @auth
                        @if (Auth::user()->guardian)
                            <a href="{{ route('parent.dashboard') }}"
                                class="hidden sm:inline-flex items-center gap-2 bg-emerald-600 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-emerald-700 transition">
                                Portal Orang Tua
                            </a>
                        @else
                            <a href="{{ route('profile.edit') }}"
                                class="hidden sm:inline-flex items-center gap-2 bg-gray-600 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                                {{ Auth::user()->name }}
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                            class="hidden sm:inline-flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-emerald-600">
                            Login
                        </a>
                    @endauth

                    <!-- Mobile Menu Button -->
                    <button @click="mobileOpen = !mobileOpen"
                        class="lg:hidden p-2 text-gray-600 hover:text-emerald-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileOpen" x-transition class="lg:hidden py-4 border-t">
                <div class="space-y-2">
                    <a href="{{ route('home') }}"
                        class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg">Beranda</a>
                    <a href="{{ route('profil') }}"
                        class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg">Profil
                        Madrasah</a>
                    <a href="{{ route('visi-misi') }}"
                        class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg">Visi
                        & Misi</a>
                    <a href="{{ route('guru-staff.index') }}"
                        class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg">Guru
                        & Staff</a>
                    <a href="{{ route('kurikulum.index') }}"
                        class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg">Kurikulum</a>
                    <a href="{{ route('kurikulum.calendar') }}"
                        class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg">Kalender
                        Akademik</a>
                    <a href="{{ route('galeri.index') }}"
                        class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg">Galeri</a>
                    <a href="{{ route('prestasi.index') }}"
                        class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg">Prestasi</a>
                    <a href="{{ route('ekskul.index') }}"
                        class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg">Ekstrakurikuler</a>
                    <a href="{{ route('pengumuman.index') }}"
                        class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg">Pengumuman</a>
                    <a href="{{ route('kontak') }}"
                        class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg">Kontak</a>

                    <div class="pt-4 space-y-2">
                        <a href="{{ route('ppdb') }}"
                            class="block px-4 py-2 bg-yellow-500 text-white text-sm font-semibold rounded-lg text-center">PPDB
                            Online</a>
                        @auth
                            @if (Auth::user()->guardian)
                                <a href="{{ route('parent.dashboard') }}"
                                    class="block px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-lg text-center">Portal
                                    Orang Tua</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                class="block px-4 py-2 bg-gray-600 text-white text-sm font-semibold rounded-lg text-center">Login</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-12">
                <!-- About -->
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-lg flex items-center justify-center text-white font-bold text-xl">
                            MI
                        </div>
                        <div>
                            <div class="font-bold text-white text-lg">MI Miftahul Ulum</div>
                            <div class="text-sm text-gray-400">Tegalsari</div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-400 mb-4 leading-relaxed">
                        Madrasah Ibtidaiyah berbasis pesantren yang mengutamakan pendidikan Qurani,
                        akhlak mulia, dan prestasi akademik untuk membentuk generasi penerus bangsa.
                    </p>
                    <div class="flex gap-3">
                        <a href="#"
                            class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-emerald-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M18.77 7.46H14.5v-1.9c0-.9.6-1.1 1-1.1h3V.5h-4.33C10.24.5 9.5 3.44 9.5 5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-emerald-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-emerald-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Links -->
                <div>
                    <h4 class="font-semibold text-white mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('profil') }}" class="hover:text-emerald-400 transition">Profil</a></li>
                        <li><a href="{{ route('kurikulum.index') }}"
                                class="hover:text-emerald-400 transition">Kurikulum</a></li>
                        <li><a href="{{ route('galeri.index') }}"
                                class="hover:text-emerald-400 transition">Galeri</a></li>
                        <li><a href="{{ route('prestasi.index') }}"
                                class="hover:text-emerald-400 transition">Prestasi</a></li>
                        <li><a href="{{ route('ppdb') }}" class="hover:text-emerald-400 transition">PPDB</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-semibold text-white mb-4">Kontak</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-400 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Desa Tegalsari, Kec. Tegalsari<br>Kab. Banyuwangi, Jawa Timur</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>0333-123456</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>info@mimiftahululum.sch.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-sm text-gray-500">
                <p>&copy; {{ date('Y') }} MI Miftahul Ulum Tegalsari. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>

    {{-- WhatsApp Floating Button --}}
    @include('components.whatsapp-button')
</body>

</html>
