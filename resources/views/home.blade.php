@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600 text-white overflow-hidden">
        <div
            class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50">
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32 relative">
            <div class="text-center max-w-3xl mx-auto">
                {{-- Featured Announcement Banner --}}
                @if ($featuredAnnouncement)
                    <a href="{{ $featuredAnnouncement->url }}"
                        class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 mb-6 hover:bg-white/20 transition-colors">
                        <span class="w-2 h-2 bg-yellow-400 rounded-full animate-pulse"></span>
                        <span class="text-sm font-medium">{{ Str::limit($featuredAnnouncement->title, 50) }}</span>
                    </a>
                @else
                    <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 mb-6">
                        <span class="w-2 h-2 bg-yellow-400 rounded-full animate-pulse"></span>
                        <span class="text-sm font-medium">Selamat Datang di MI Miftahul Ulum</span>
                    </div>
                @endif

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                    MI Miftahul Ulum <br class="hidden sm:block">
                    <span class="text-emerald-200">Tegalsari</span>
                </h1>
                <p class="text-lg md:text-xl text-emerald-100 mb-8 leading-relaxed">
                    Mendidik generasi Qurani yang berakhlak mulia, cerdas, dan berprestasi.
                    Membangun fondasi ilmu dan iman untuk masa depan gemilang.
                </p>
                <div class="flex flex-row gap-3 justify-center">
                    <a href="{{ route('profil') }}"
                        class="inline-flex items-center justify-center gap-2 bg-white text-emerald-700 px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-semibold hover:bg-emerald-50 transition-colors shadow-lg hover:shadow-xl text-sm sm:text-base">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                            </path>
                        </svg>
                        Profil Sekolah
                    </a>
                    <a href="{{ route('kontak') }}"
                        class="inline-flex items-center justify-center gap-2 bg-emerald-600/50 backdrop-blur-sm text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-semibold hover:bg-emerald-600/70 transition-colors border border-white/20 text-sm sm:text-base">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Quick Info Section --}}
    <section class="py-8 sm:py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-6">
                <div
                    class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-3 sm:p-6 text-center border border-emerald-100">
                    <div
                        class="w-8 h-8 sm:w-12 sm:h-12 bg-emerald-600 rounded-lg flex items-center justify-center mx-auto mb-2 sm:mb-4">
                        <svg class="w-4 h-4 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z">
                            </path>
                        </svg>
                    </div>
                    <div class="text-xl sm:text-3xl font-bold text-emerald-700 mb-0.5 sm:mb-1">250+</div>
                    <div class="text-gray-600 text-xs sm:text-sm">Siswa Aktif</div>
                </div>
                <div
                    class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-3 sm:p-6 text-center border border-blue-100">
                    <div
                        class="w-8 h-8 sm:w-12 sm:h-12 bg-blue-600 rounded-lg flex items-center justify-center mx-auto mb-2 sm:mb-4">
                        <svg class="w-4 h-4 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <div class="text-xl sm:text-3xl font-bold text-blue-700 mb-0.5 sm:mb-1">20+</div>
                    <div class="text-gray-600 text-xs sm:text-sm">Guru & Staff</div>
                </div>
                <div
                    class="bg-gradient-to-br from-amber-50 to-yellow-50 rounded-xl p-3 sm:p-6 text-center border border-amber-100">
                    <div
                        class="w-8 h-8 sm:w-12 sm:h-12 bg-amber-600 rounded-lg flex items-center justify-center mx-auto mb-2 sm:mb-4">
                        <svg class="w-4 h-4 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
                            </path>
                        </svg>
                    </div>
                    <div class="text-xl sm:text-3xl font-bold text-amber-700 mb-0.5 sm:mb-1">15+</div>
                    <div class="text-gray-600 text-xs sm:text-sm">Tahun</div>
                </div>
                <div
                    class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-3 sm:p-6 text-center border border-purple-100">
                    <div
                        class="w-8 h-8 sm:w-12 sm:h-12 bg-purple-600 rounded-lg flex items-center justify-center mx-auto mb-2 sm:mb-4">
                        <svg class="w-4 h-4 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <div class="text-xl sm:text-3xl font-bold text-purple-700 mb-0.5 sm:mb-1">A</div>
                    <div class="text-gray-600 text-xs sm:text-sm">Akreditasi</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured Stories Section --}}
    @if ($featuredStories->count() > 0)
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <span
                        class="inline-block bg-emerald-100 text-emerald-700 text-sm font-semibold px-3 py-1 rounded-full mb-4">Cerita
                        Kami</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Kisah dari MI Miftahul Ulum</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach ($featuredStories as $story)
                        <article
                            class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-shadow border border-gray-100 overflow-hidden group">
                            <div
                                class="h-32 sm:h-48 bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center">
                                @if ($story->cover_image)
                                    <img src="{{ $story->cover_image }}" alt="{{ $story->title }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                        </path>
                                    </svg>
                                @endif
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                                    <span>{{ $story->published_at->format('d M Y') }}</span>
                                    <span>•</span>
                                    <span class="text-emerald-600">{{ $story->type_label }}</span>
                                </div>
                                <h3
                                    class="font-bold text-lg text-gray-900 mb-2 group-hover:text-emerald-600 transition-colors">
                                    {{ $story->title }}
                                </h3>
                                @if ($story->excerpt)
                                    <p class="text-gray-600 text-sm leading-relaxed">
                                        {{ Str::limit($story->excerpt, 100) }}
                                    </p>
                                @endif
                            </div>
                            <a href="{{ $story->url }}" class="absolute inset-0"></a>
                        </article>
                    @endforeach
                </div>
                <div class="text-center mt-10">
                    <a href="{{ route('cerita.index') }}"
                        class="inline-flex items-center gap-2 bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-colors">
                        Lihat Semua Cerita
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- About Preview Section --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span
                        class="inline-block bg-emerald-100 text-emerald-700 text-sm font-semibold px-3 py-1 rounded-full mb-4">Tentang
                        Kami</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                        Pendidikan Islami <span class="text-emerald-600">Berkualitas</span>
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        MI Miftahul Ulum Tegalsari adalah lembaga pendidikan dasar Islam yang berkomitmen untuk memberikan
                        pendidikan yang seimbang antara ilmu pengetahuan umum dan nilai-nilai keislaman.
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-8">
                        Dengan kurikulum yang terintegrasi dan pengajar yang berpengalaman, kami memastikan setiap
                        siswa mendapatkan bekal yang cukup untuk menghadapi tantangan masa depan.
                    </p>
                    <a href="/tentang-kami"
                        class="inline-flex items-center gap-2 text-emerald-600 font-semibold hover:text-emerald-700 transition-colors">
                        Pelajari Lebih Lanjut
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
                <div class="relative">
                    <div class="bg-gradient-to-br from-emerald-600 to-teal-600 rounded-2xl p-8 text-white">
                        <h3 class="text-xl font-bold mb-4">Visi Kami</h3>
                        <p class="text-emerald-100 leading-relaxed mb-6">
                            "Menjadi madrasah unggul yang mencetak generasi Qurani, berakhlak mulia,
                            cerdas, dan berprestasi dalam bidang akademik maupun non-akademik."
                        </p>
                        <a href="{{ route('visi-misi') }}"
                            class="inline-flex items-center gap-2 bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition-colors text-sm font-medium">
                            Lihat Visi & Misi Lengkap
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Latest Articles Section --}}
    @if ($latestArticles->count() > 0)
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <span
                        class="inline-block bg-blue-100 text-blue-700 text-sm font-semibold px-3 py-1 rounded-full mb-4">Artikel</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Wawasan untuk Orang Tua</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach ($latestArticles as $article)
                        <article
                            class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-shadow border border-gray-100 overflow-hidden group relative">
                            <div
                                class="h-32 sm:h-48 bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center">
                                @if ($article->cover_image)
                                    <img src="{{ $article->cover_image }}" alt="{{ $article->title }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                        </path>
                                    </svg>
                                @endif
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                                    <span>{{ $article->published_at->format('d M Y') }}</span>
                                    <span>•</span>
                                    <span class="text-blue-600">{{ $article->type_label }}</span>
                                </div>
                                <h3
                                    class="font-bold text-lg text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">
                                    {{ $article->title }}
                                </h3>
                                @if ($article->excerpt)
                                    <p class="text-gray-600 text-sm leading-relaxed">
                                        {{ Str::limit($article->excerpt, 100) }}
                                    </p>
                                @endif
                            </div>
                            <a href="{{ $article->url }}" class="absolute inset-0"></a>
                        </article>
                    @endforeach
                </div>
                <div class="text-center mt-10">
                    <a href="{{ route('artikel.index') }}"
                        class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                        Lihat Semua Artikel
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- CTA Section --}}
    <section class="py-16 bg-gradient-to-br from-emerald-700 to-teal-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Bergabunglah Bersama Kami</h2>
            <p class="text-emerald-100 text-lg mb-8 max-w-2xl mx-auto">
                Daftarkan putra-putri Anda di MI Miftahul Ulum Tegalsari untuk mendapatkan pendidikan
                berkualitas dengan nilai-nilai keislaman.
            </p>
            <a href="{{ route('kontak') }}"
                class="inline-flex items-center gap-2 bg-white text-emerald-700 px-8 py-4 rounded-lg font-bold text-lg hover:bg-emerald-50 transition-colors shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
                Daftar Sekarang
            </a>
        </div>
    </section>
@endsection
