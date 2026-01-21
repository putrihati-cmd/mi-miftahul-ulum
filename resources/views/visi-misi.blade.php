@extends('layouts.app')

@section('title', 'Visi & Misi')

@section('content')
    {{-- Page Header --}}
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Visi & Misi</h1>
            <p class="text-emerald-100 text-lg max-w-2xl mx-auto">Arah dan tujuan pendidikan MI Miftahul Ulum</p>
        </div>
    </section>

    {{-- Breadcrumb --}}
    <div class="bg-gray-100 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center gap-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a>
                <span>›</span>
                <span class="text-gray-900 font-medium">Visi & Misi</span>
            </nav>
        </div>
    </div>

    {{-- Visi Section --}}
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <div
                    class="w-20 h-20 bg-gradient-to-br from-emerald-500 to-teal-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                        </path>
                    </svg>
                </div>
                <span
                    class="inline-block bg-emerald-100 text-emerald-700 text-sm font-semibold px-3 py-1 rounded-full mb-4">Visi</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Visi Madrasah</h2>
            </div>
            <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl p-8 md:p-12 border border-emerald-100">
                <blockquote class="text-xl md:text-2xl text-center text-gray-800 leading-relaxed font-medium italic">
                    "Menjadi Madrasah Unggul yang Mencetak Generasi Qurani, Berakhlak Mulia, Cerdas,
                    dan Berprestasi dalam Bidang Akademik maupun Non-Akademik"
                </blockquote>
            </div>
        </div>
    </section>

    {{-- Misi Section --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <div
                    class="w-20 h-20 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span
                    class="inline-block bg-blue-100 text-blue-700 text-sm font-semibold px-3 py-1 rounded-full mb-4">Misi</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Misi Madrasah</h2>
            </div>
            <div class="space-y-4">
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex gap-4">
                    <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center shrink-0">
                        <span class="text-emerald-600 font-bold">1</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-1">Menanamkan Nilai-Nilai Keislaman</h3>
                        <p class="text-gray-600 text-sm">Menanamkan nilai-nilai keislaman melalui pembiasaan ibadah, akhlak
                            mulia, dan pembelajaran Al-Quran secara intensif.</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex gap-4">
                    <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center shrink-0">
                        <span class="text-emerald-600 font-bold">2</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-1">Menyelenggarakan Pendidikan Berkualitas</h3>
                        <p class="text-gray-600 text-sm">Menyelenggarakan pendidikan yang berkualitas sesuai dengan
                            kurikulum nasional dan kurikulum kepesantrenan.</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex gap-4">
                    <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center shrink-0">
                        <span class="text-emerald-600 font-bold">3</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-1">Mengembangkan Potensi Siswa</h3>
                        <p class="text-gray-600 text-sm">Mengembangkan potensi siswa dalam bidang akademik, seni, olahraga,
                            dan keterampilan hidup.</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex gap-4">
                    <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center shrink-0">
                        <span class="text-emerald-600 font-bold">4</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-1">Menciptakan Lingkungan Belajar Kondusif</h3>
                        <p class="text-gray-600 text-sm">Menciptakan lingkungan belajar yang aman, nyaman, dan kondusif
                            untuk tumbuh kembang siswa.</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex gap-4">
                    <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center shrink-0">
                        <span class="text-emerald-600 font-bold">5</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-1">Menjalin Kerjasama dengan Stakeholder</h3>
                        <p class="text-gray-600 text-sm">Menjalin kerjasama yang harmonis antara madrasah, orang tua,
                            masyarakat, dan pemerintah.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Tujuan Section --}}
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span
                    class="inline-block bg-amber-100 text-amber-700 text-sm font-semibold px-3 py-1 rounded-full mb-4">Tujuan</span>
                <h2 class="text-3xl font-bold text-gray-900">Tujuan Pendidikan</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-6 border border-emerald-100">
                    <h3 class="font-bold text-gray-900 mb-3">Lulusan Hafal Juz Amma</h3>
                    <p class="text-gray-600 text-sm">Setiap lulusan mampu menghafal minimal Juz Amma dengan tajwid yang
                        benar.</p>
                </div>
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
                    <h3 class="font-bold text-gray-900 mb-3">Terbiasa Sholat 5 Waktu</h3>
                    <p class="text-gray-600 text-sm">Menanamkan kebiasaan sholat 5 waktu berjamaah dan tepat waktu.</p>
                </div>
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-6 border border-purple-100">
                    <h3 class="font-bold text-gray-900 mb-3">Berakhlak Mulia</h3>
                    <p class="text-gray-600 text-sm">Membentuk karakter siswa yang sopan, jujur, disiplin, dan bertanggung
                        jawab.</p>
                </div>
                <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl p-6 border border-amber-100">
                    <h3 class="font-bold text-gray-900 mb-3">Berprestasi Akademik</h3>
                    <p class="text-gray-600 text-sm">Mencapai nilai akademik yang baik dan siap melanjutkan ke jenjang
                        pendidikan berikutnya.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
