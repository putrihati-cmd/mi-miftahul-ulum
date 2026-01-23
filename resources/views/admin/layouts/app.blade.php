<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Admin MI Miftahul Ulum</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">
    <div class="flex">
        {{-- Sidebar --}}
        <aside class="w-64 bg-emerald-800 min-h-screen text-white fixed">
            <div class="p-6 border-b border-emerald-700">
                <h1 class="text-lg font-bold">📚 MI Miftahul Ulum</h1>
                <p class="text-emerald-300 text-sm">Panel Admin</p>
            </div>

            <nav class="p-4">
                <p class="text-emerald-400 text-xs uppercase font-semibold mb-3">Menu Utama</p>

                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                    Dashboard
                </a>

                <p class="text-emerald-400 text-xs uppercase font-semibold mt-6 mb-3">Konten</p>

                <a href="{{ route('admin.posts.index', ['type' => 'story']) }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->is('admin/posts*') && request('type') === 'story' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                        </path>
                    </svg>
                    Cerita
                </a>

                <a href="{{ route('admin.posts.index', ['type' => 'article']) }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->is('admin/posts*') && request('type') === 'article' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                    Artikel
                </a>

                <a href="{{ route('admin.posts.index', ['type' => 'announcement']) }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->is('admin/posts*') && request('type') === 'announcement' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z">
                        </path>
                    </svg>
                    Pengumuman
                </a>

                <p class="text-emerald-400 text-xs uppercase font-semibold mt-6 mb-3">PPDB</p>

                <a href="{{ route('admin.ppdb.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.ppdb.*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                        </path>
                    </svg>
                    Pendaftaran
                </a>

                <p class="text-emerald-400 text-xs uppercase font-semibold mt-6 mb-3">Halaman</p>

                <a href="{{ route('admin.pages.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.pages.*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Halaman Statis
                </a>

                <p class="text-emerald-400 text-xs uppercase font-semibold mt-6 mb-3">Modul SNP</p>

                <a href="{{ route('admin.teachers.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.teachers.*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z">
                        </path>
                    </svg>
                    Guru & Staff
                </a>

                <a href="{{ route('admin.galleries.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.galleries.*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    Galeri
                </a>

                <a href="{{ route('admin.achievements.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.achievements.*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
                        </path>
                    </svg>
                    Prestasi
                </a>

                <a href="{{ route('admin.extracurriculars.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.extracurriculars.*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                    Ekstrakurikuler
                </a>

                <a href="{{ route('admin.facilities.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.facilities.*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                    Fasilitas
                </a>

                <p class="text-emerald-400 text-xs uppercase font-semibold mt-6 mb-3">Kurikulum</p>

                <a href="{{ route('admin.curriculum.structure.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.curriculum.structure.*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                    Struktur Kurikulum
                </a>

                <a href="{{ route('admin.curriculum.calendar.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.curriculum.calendar.*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    Kalender Akademik
                </a>

                <a href="{{ route('admin.curriculum.documents.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.curriculum.documents.*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Dokumen Kurikulum
                </a>

                <p class="text-emerald-400 text-xs uppercase font-semibold mt-6 mb-3">Pengaturan</p>

                <a href="{{ route('admin.settings.general') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.settings.general*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                        </path>
                    </svg>
                    Pengaturan Umum
                </a>

                <a href="{{ route('admin.settings.whatsapp') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.settings.whatsapp*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                    </svg>
                    Pengaturan WhatsApp
                </a>

                <a href="{{ route('admin.settings.social-media') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.settings.social-media*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z">
                        </path>
                    </svg>
                    Media Sosial
                </a>

                <a href="{{ route('admin.settings.statistics') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.settings.statistics*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    Statistik Sekolah
                </a>

                <a href="{{ route('admin.settings.privacy-policy') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('admin.settings.privacy-policy*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700/50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                        </path>
                    </svg>
                    Kebijakan Privasi
                </a>

                <div class="mt-8 pt-4 border-t border-emerald-700">
                    <a href="{{ route('home') }}" target="_blank"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg text-emerald-200 hover:bg-emerald-700/50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                        Lihat Website
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-emerald-200 hover:bg-emerald-700/50 text-left">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        {{-- Main Content --}}
        <main class="flex-1 ml-64">
            {{-- Header --}}
            <header class="bg-white shadow-sm sticky top-0 z-10">
                <div class="px-8 py-4 flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-800">@yield('header', 'Dashboard')</h2>
                    <div class="flex items-center gap-4">
                        <span class="text-gray-600 text-sm">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </header>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="mx-8 mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mx-8 mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Page Content --}}
            <div class="p-8">
                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>
