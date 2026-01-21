@extends('layouts.app')

@section('title', 'Penerimaan Peserta Didik Baru')

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600 text-white overflow-hidden">
        <div
            class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50">
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32 relative">
            <div class="text-center max-w-3xl mx-auto">
                <span class="inline-block bg-white/20 backdrop-blur-sm text-sm font-medium px-4 py-2 rounded-full mb-6">
                    📚 Tahun Ajaran 2026/2027
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                    Penerimaan Peserta <br class="hidden sm:block">
                    <span class="text-emerald-200">Didik Baru</span>
                </h1>
                <p class="text-lg md:text-xl text-emerald-100 mb-8 leading-relaxed max-w-2xl mx-auto">
                    Kami senang Anda tertarik dengan MI Miftahul Ulum. Mari kenali kami lebih dekat
                    dan temukan pendidikan terbaik untuk putra-putri Anda.
                </p>
                <a href="#cara-bergabung"
                    class="inline-flex items-center gap-2 bg-white text-emerald-700 px-6 py-3 rounded-lg font-semibold hover:bg-emerald-50 transition-colors shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                    Pelajari Cara Bergabung
                </a>
            </div>
        </div>
    </section>

    {{-- Cara Bergabung Section --}}
    <section id="cara-bergabung" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span
                    class="inline-block bg-emerald-100 text-emerald-700 text-sm font-semibold px-3 py-1 rounded-full mb-4">Cara
                    Bergabung</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Tiga Langkah Sederhana</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Kami percaya proses mengenal sekolah harus nyaman dan tanpa tekanan.
                    Berikut langkah yang bisa Anda tempuh.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Step 1 --}}
                <div
                    class="relative bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl p-8 border border-emerald-100">
                    <div
                        class="w-14 h-14 bg-emerald-600 rounded-xl flex items-center justify-center text-white text-2xl font-bold mb-6">
                        1
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Kenali Kami</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Jelajahi website kami, baca cerita-cerita dari madrasah, dan pahami bagaimana kami mendidik.
                        Anda juga bisa berkunjung langsung untuk melihat suasana belajar.
                    </p>
                </div>

                {{-- Step 2 --}}
                <div class="relative bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-8 border border-blue-100">
                    <div
                        class="w-14 h-14 bg-blue-600 rounded-xl flex items-center justify-center text-white text-2xl font-bold mb-6">
                        2
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Diskusi dengan Kami</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Hubungi kami via WhatsApp atau datang langsung. Ceritakan tentang putra-putri Anda,
                        tanyakan apa saja yang ingin diketahui. Kami senang mendengarkan.
                    </p>
                </div>

                {{-- Step 3 --}}
                <div class="relative bg-gradient-to-br from-amber-50 to-yellow-50 rounded-2xl p-8 border border-amber-100">
                    <div
                        class="w-14 h-14 bg-amber-600 rounded-xl flex items-center justify-center text-white text-2xl font-bold mb-6">
                        3
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Daftar Resmi</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Jika sudah yakin, kami akan memandu proses pendaftaran dengan mudah.
                        Tim kami siap membantu setiap langkahnya.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Siapa yang Kami Terima Section --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span
                        class="inline-block bg-purple-100 text-purple-700 text-sm font-semibold px-3 py-1 rounded-full mb-4">Siapa
                        yang Kami Terima</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                        Setiap Anak <span class="text-emerald-600">Unik</span>
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Kami tidak mencari anak yang "sempurna". Kami mencari keluarga yang siap
                        berjalan bersama dalam mendidik anak dengan nilai-nilai Islam.
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Usia Minimal 6 Tahun</h4>
                                <p class="text-gray-600 text-sm">Per Juli tahun ajaran baru</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Kesiapan Belajar</h4>
                                <p class="text-gray-600 text-sm">Mampu berinteraksi sosial dasar dan siap mengikuti kegiatan
                                    belajar</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Dukungan Orang Tua</h4>
                                <p class="text-gray-600 text-sm">Komitmen untuk mendampingi dan bekerja sama dengan madrasah
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-emerald-600 to-teal-600 rounded-2xl p-8 text-white">
                    <h3 class="text-2xl font-bold mb-4">💡 Yang Kami Percaya</h3>
                    <p class="text-emerald-100 leading-relaxed mb-6">
                        "Setiap anak membawa potensi unik dari Allah. Tugas kami adalah membantu
                        mereka menemukan dan mengembangkan potensi itu, bukan mencetak mereka
                        dalam satu cetakan yang sama."
                    </p>
                    <p class="text-sm text-emerald-200">— Filosofi Pendidikan MI Miftahul Ulum</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Jadwal & Informasi Section --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span
                    class="inline-block bg-blue-100 text-blue-700 text-sm font-semibold px-3 py-1 rounded-full mb-4">Jadwal
                    & Informasi</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Tahun Ajaran 2026/2027</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div
                    class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-6 border border-emerald-100 text-center">
                    <div class="w-12 h-12 bg-emerald-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Gelombang 1</h3>
                    <p class="text-emerald-600 font-semibold">1 Februari - 31 Maret 2026</p>
                    <p class="text-gray-500 text-sm mt-2">Pendaftaran awal dengan ketersediaan tempat lebih banyak</p>
                </div>

                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100 text-center">
                    <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Gelombang 2</h3>
                    <p class="text-blue-600 font-semibold">1 April - 31 Mei 2026</p>
                    <p class="text-gray-500 text-sm mt-2">Jika kuota masih tersedia</p>
                </div>

                <div
                    class="bg-gradient-to-br from-amber-50 to-yellow-50 rounded-xl p-6 border border-amber-100 text-center">
                    <div class="w-12 h-12 bg-amber-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Mulai Belajar</h3>
                    <p class="text-amber-600 font-semibold">Juli 2026</p>
                    <p class="text-gray-500 text-sm mt-2">Awal tahun ajaran baru</p>
                </div>
            </div>

            <div class="mt-12 bg-gray-100 rounded-xl p-6 text-center">
                <p class="text-gray-600">
                    <span class="font-semibold text-gray-900">📌 Catatan:</span>
                    Kuota siswa baru terbatas untuk menjaga kualitas pembelajaran.
                    Kami sarankan untuk menghubungi kami sedini mungkin.
                </p>
            </div>
        </div>
    </section>

    {{-- Hubungi Kami Section --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2">
                    <div class="p-8 lg:p-12">
                        <span
                            class="inline-block bg-green-100 text-green-700 text-sm font-semibold px-3 py-1 rounded-full mb-4">Hubungi
                            Kami</span>
                        <h2 class="text-3xl font-bold text-gray-900 mb-4">Kami Siap Membantu</h2>
                        <p class="text-gray-600 mb-8">
                            Punya pertanyaan? Ingin berkunjung? Jangan ragu untuk menghubungi kami.
                            Tim kami akan dengan senang hati membantu Anda.
                        </p>

                        <div class="space-y-4 mb-8">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">WhatsApp</p>
                                    <p class="font-semibold text-gray-900">0812-3456-7890</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Telepon</p>
                                    <p class="font-semibold text-gray-900">(0333) 123-4567</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Kunjungi Kami</p>
                                    <p class="font-semibold text-gray-900">Jl. Tegalsari No. 123, Banyuwangi</p>
                                </div>
                            </div>
                        </div>

                        <a href="https://wa.me/6281234567890?text=Assalamualaikum,%20saya%20ingin%20bertanya%20tentang%20PPDB%20MI%20Miftahul%20Ulum"
                            target="_blank"
                            class="inline-flex items-center gap-3 bg-green-500 text-white px-6 py-4 rounded-xl font-semibold hover:bg-green-600 transition-colors shadow-lg">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            Chat via WhatsApp
                        </a>
                    </div>

                    <div class="bg-gradient-to-br from-emerald-600 to-teal-600 p-8 lg:p-12 text-white flex items-center">
                        <div>
                            <h3 class="text-2xl font-bold mb-4">🏫 Kunjungi Madrasah Kami</h3>
                            <p class="text-emerald-100 leading-relaxed mb-6">
                                Tidak ada yang lebih baik dari melihat langsung. Kami mengundang Anda
                                untuk berkunjung, melihat suasana belajar, dan berbincang dengan guru-guru kami.
                            </p>
                            <p class="text-emerald-200 text-sm">
                                <strong>Jam Kunjungan:</strong><br>
                                Senin - Jumat: 08.00 - 14.00 WIB<br>
                                Sabtu: 08.00 - 11.00 WIB
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Penutup --}}
    <section class="py-20 bg-gradient-to-br from-emerald-700 to-teal-700 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">
                Pendidikan Terbaik Dimulai dari <span class="text-emerald-200">Hubungan yang Baik</span>
            </h2>
            <p class="text-emerald-100 text-lg mb-8 leading-relaxed">
                Kami tidak sekadar menerima siswa, kami menyambut keluarga baru.
                Mari kenal lebih dekat dan temukan apakah MI Miftahul Ulum adalah tempat yang tepat
                untuk putra-putri Anda.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="https://wa.me/6281234567890?text=Assalamualaikum,%20saya%20ingin%20bertanya%20tentang%20PPDB%20MI%20Miftahul%20Ulum"
                    target="_blank"
                    class="inline-flex items-center justify-center gap-2 bg-white text-emerald-700 px-8 py-4 rounded-lg font-bold text-lg hover:bg-emerald-50 transition-colors shadow-lg">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                    </svg>
                    Hubungi via WhatsApp
                </a>
                <a href="{{ route('kontak') }}"
                    class="inline-flex items-center justify-center gap-2 bg-emerald-600/50 backdrop-blur-sm text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-emerald-600/70 transition-colors border border-white/20">
                    Lihat Kontak Lengkap
                </a>
            </div>
        </div>
    </section>
@endsection
