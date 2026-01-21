@extends('layouts.app')

@section('title', 'Berita')

@section('content')
    {{-- Page Header --}}
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Berita & Kegiatan</h1>
            <p class="text-emerald-100 text-lg max-w-2xl mx-auto">Update terbaru seputar kegiatan MI Miftahul Ulum</p>
        </div>
    </section>

    {{-- Breadcrumb --}}
    <div class="bg-gray-100 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center gap-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a>
                <span>›</span>
                <span class="text-gray-900 font-medium">Berita</span>
            </nav>
        </div>
    </div>

    {{-- News List --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                {{-- News Card 1 --}}
                <article
                    class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-shadow border border-gray-100 overflow-hidden group">
                    <div class="h-48 bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z">
                            </path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                            <span>15 Januari 2026</span>
                            <span>•</span>
                            <span class="text-emerald-600">Kegiatan</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2 group-hover:text-emerald-600 transition-colors">
                            Peringatan Maulid Nabi Muhammad SAW
                        </h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">
                            MI Miftahul Ulum menggelar peringatan Maulid Nabi Muhammad SAW dengan berbagai rangkaian acara
                            seperti pembacaan sholawat, lomba adzan, dan ceramah agama.
                        </p>
                        <a href="#" class="text-emerald-600 text-sm font-semibold hover:text-emerald-700">Baca
                            Selengkapnya →</a>
                    </div>
                </article>

                {{-- News Card 2 --}}
                <article
                    class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-shadow border border-gray-100 overflow-hidden group">
                    <div class="h-48 bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
                            </path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                            <span>10 Januari 2026</span>
                            <span>•</span>
                            <span class="text-emerald-600">Prestasi</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2 group-hover:text-emerald-600 transition-colors">
                            Siswa MI Miftahul Ulum Raih Juara MTQ Kabupaten
                        </h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">
                            Ananda Fatimah Az-Zahra berhasil meraih juara 1 cabang Tilawah pada MTQ tingkat Kabupaten
                            Banyuwangi tahun 2026.
                        </p>
                        <a href="#" class="text-emerald-600 text-sm font-semibold hover:text-emerald-700">Baca
                            Selengkapnya →</a>
                    </div>
                </article>

                {{-- News Card 3 --}}
                <article
                    class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-shadow border border-gray-100 overflow-hidden group">
                    <div class="h-48 bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z">
                            </path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                            <span>5 Januari 2026</span>
                            <span>•</span>
                            <span class="text-emerald-600">Pengumuman</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2 group-hover:text-emerald-600 transition-colors">
                            Pendaftaran Siswa Baru 2026/2027 Dibuka
                        </h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">
                            MI Miftahul Ulum membuka pendaftaran siswa baru untuk tahun ajaran 2026/2027.
                            Segera daftarkan putra-putri Anda.
                        </p>
                        <a href="#" class="text-emerald-600 text-sm font-semibold hover:text-emerald-700">Baca
                            Selengkapnya →</a>
                    </div>
                </article>

                {{-- News Card 4 --}}
                <article
                    class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-shadow border border-gray-100 overflow-hidden group">
                    <div class="h-48 bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                            <span>28 Desember 2025</span>
                            <span>•</span>
                            <span class="text-emerald-600">Kegiatan</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2 group-hover:text-emerald-600 transition-colors">
                            Khataman Al-Quran Kelas 6
                        </h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">
                            Sebanyak 35 siswa kelas 6 telah berhasil khatam Al-Quran dan mengikuti wisuda tahfidz
                            yang dihadiri oleh orang tua wali.
                        </p>
                        <a href="#" class="text-emerald-600 text-sm font-semibold hover:text-emerald-700">Baca
                            Selengkapnya →</a>
                    </div>
                </article>

                {{-- News Card 5 --}}
                <article
                    class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-shadow border border-gray-100 overflow-hidden group">
                    <div class="h-48 bg-gradient-to-br from-red-400 to-rose-500 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                            <span>20 Desember 2025</span>
                            <span>•</span>
                            <span class="text-emerald-600">Kegiatan</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2 group-hover:text-emerald-600 transition-colors">
                            Rapat Koordinasi Wali Murid Semester Ganjil
                        </h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">
                            Madrasah mengadakan rapat koordinasi dengan wali murid untuk membahas perkembangan
                            siswa semester ganjil.
                        </p>
                        <a href="#" class="text-emerald-600 text-sm font-semibold hover:text-emerald-700">Baca
                            Selengkapnya →</a>
                    </div>
                </article>

                {{-- News Card 6 --}}
                <article
                    class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-shadow border border-gray-100 overflow-hidden group">
                    <div class="h-48 bg-gradient-to-br from-cyan-400 to-sky-500 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                            <span>15 Desember 2025</span>
                            <span>•</span>
                            <span class="text-emerald-600">Kegiatan</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2 group-hover:text-emerald-600 transition-colors">
                            Class Meeting dan Pentas Seni Akhir Semester
                        </h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">
                            Berbagai lomba dan pentas seni digelar untuk memeriahkan akhir semester ganjil
                            tahun ajaran 2025/2026.
                        </p>
                        <a href="#" class="text-emerald-600 text-sm font-semibold hover:text-emerald-700">Baca
                            Selengkapnya →</a>
                    </div>
                </article>
            </div>

            {{-- Pagination Placeholder --}}
            <div class="mt-12 flex justify-center">
                <nav class="flex items-center gap-2">
                    <span class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-medium">1</span>
                    <a href="#"
                        class="px-4 py-2 bg-white text-gray-700 rounded-lg hover:bg-gray-100 border border-gray-200">2</a>
                    <a href="#"
                        class="px-4 py-2 bg-white text-gray-700 rounded-lg hover:bg-gray-100 border border-gray-200">3</a>
                    <span class="px-2 text-gray-500">...</span>
                    <a href="#"
                        class="px-4 py-2 bg-white text-gray-700 rounded-lg hover:bg-gray-100 border border-gray-200">→</a>
                </nav>
            </div>
        </div>
    </section>
@endsection
