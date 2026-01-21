@extends('layouts.app')

@section('title', 'Profil Sekolah')

@section('content')
    {{-- Page Header --}}
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Profil Sekolah</h1>
            <p class="text-emerald-100 text-lg max-w-2xl mx-auto">Mengenal lebih dekat MI Miftahul Ulum Tegalsari</p>
        </div>
    </section>

    {{-- Breadcrumb --}}
    <div class="bg-gray-100 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center gap-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a>
                <span>›</span>
                <span class="text-gray-900 font-medium">Profil</span>
            </nav>
        </div>
    </div>

    {{-- About Section --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span
                        class="inline-block bg-emerald-100 text-emerald-700 text-sm font-semibold px-3 py-1 rounded-full mb-4">Sejarah</span>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Tentang MI Miftahul Ulum</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        MI Miftahul Ulum Tegalsari didirikan pada tahun 2008 oleh para tokoh masyarakat dan ulama setempat
                        yang memiliki cita-cita mulia untuk menyediakan pendidikan dasar Islam berkualitas.
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Nama "Miftahul Ulum" yang berarti "Kunci Ilmu" mencerminkan harapan kami bahwa madrasah ini
                        akan menjadi pintu pembuka bagi para siswa untuk menggapai ilmu pengetahuan yang luas.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Sejak berdiri hingga saat ini, MI Miftahul Ulum telah meluluskan ribuan alumni yang tersebar
                        di berbagai jenjang pendidikan lanjutan dan profesi.
                    </p>
                </div>
                <div class="bg-gradient-to-br from-emerald-600 to-teal-600 rounded-2xl p-8 text-white">
                    <h3 class="text-2xl font-bold mb-6">Identitas Madrasah</h3>
                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between py-3 border-b border-white/20">
                            <span class="text-emerald-100">Nama</span>
                            <span class="font-semibold">MI Miftahul Ulum</span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-white/20">
                            <span class="text-emerald-100">NPSN</span>
                            <span class="font-semibold">60714512</span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-white/20">
                            <span class="text-emerald-100">Akreditasi</span>
                            <span class="font-semibold">A (Unggul)</span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-white/20">
                            <span class="text-emerald-100">Tahun Berdiri</span>
                            <span class="font-semibold">2008</span>
                        </div>
                        <div class="flex justify-between py-3">
                            <span class="text-emerald-100">Status</span>
                            <span class="font-semibold">Swasta</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Facilities Section --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span
                    class="inline-block bg-emerald-100 text-emerald-700 text-sm font-semibold px-3 py-1 rounded-full mb-4">Fasilitas</span>
                <h2 class="text-3xl font-bold text-gray-900">Fasilitas Madrasah</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">12 Ruang Kelas</h3>
                    <p class="text-gray-600 text-sm">Ruang kelas nyaman dengan ventilasi baik</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Perpustakaan</h3>
                    <p class="text-gray-600 text-sm">Koleksi buku pelajaran dan buku islami</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Lab Komputer</h3>
                    <p class="text-gray-600 text-sm">20 unit PC untuk pembelajaran TIK</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Musholla</h3>
                    <p class="text-gray-600 text-sm">Tempat ibadah dan kegiatan keagamaan</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Lapangan</h3>
                    <p class="text-gray-600 text-sm">Lapangan serbaguna untuk olahraga</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">UKS</h3>
                    <p class="text-gray-600 text-sm">Unit Kesehatan Sekolah dengan P3K</p>
                </div>
            </div>
        </div>
    </section>
@endsection
