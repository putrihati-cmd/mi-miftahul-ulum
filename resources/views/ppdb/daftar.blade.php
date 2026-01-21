@extends('layouts.app')

@section('title', 'Formulir Pendaftaran PPDB')

@section('content')
    {{-- Header --}}
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block bg-white/20 backdrop-blur-sm text-sm font-medium px-4 py-2 rounded-full mb-4">
                📚 Tahun Ajaran 2026/2027
            </span>
            <h1 class="text-3xl md:text-4xl font-bold mb-2">Formulir Pendaftaran</h1>
            <p class="text-emerald-100">Penerimaan Peserta Didik Baru MI Miftahul Ulum</p>
        </div>
    </section>

    {{-- Breadcrumb --}}
    <div class="bg-gray-100 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center gap-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a>
                <span>›</span>
                <a href="{{ route('ppdb') }}" class="hover:text-emerald-600">PPDB</a>
                <span>›</span>
                <span class="text-gray-900 font-medium">Formulir Pendaftaran</span>
            </nav>
        </div>
    </div>

    {{-- Form Section --}}
    <section class="py-12 bg-gray-50">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Info Box --}}
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-8">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="text-sm text-blue-800">
                        <p class="font-semibold mb-1">Petunjuk Pengisian</p>
                        <p>Mohon isi data dengan benar dan lengkap. Setelah mendaftar, tim kami akan menghubungi Anda
                            melalui WhatsApp untuk informasi selanjutnya.</p>
                    </div>
                </div>
            </div>

            {{-- Error Summary --}}
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-red-500 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="text-sm text-red-800">
                            <p class="font-semibold mb-1">Mohon perbaiki kesalahan berikut:</p>
                            <ul class="list-disc ml-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Registration Form --}}
            <form action="{{ route('ppdb.daftar.store') }}" method="POST"
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8">
                @csrf

                <h2 class="text-lg font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100">
                    👦 Data Calon Siswa
                </h2>

                {{-- Nama Lengkap --}}
                <div class="mb-5">
                    <label for="nama_lengkap" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Lengkap Anak <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('nama_lengkap') border-red-500 @enderror"
                        placeholder="Contoh: Muhammad Ahmad Fauzan" required>
                </div>

                {{-- Jenis Kelamin --}}
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Jenis Kelamin <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="jenis_kelamin" value="L"
                                {{ old('jenis_kelamin') === 'L' ? 'checked' : '' }}
                                class="w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500">
                            <span class="text-gray-700">Laki-laki</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="jenis_kelamin" value="P"
                                {{ old('jenis_kelamin') === 'P' ? 'checked' : '' }}
                                class="w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500">
                            <span class="text-gray-700">Perempuan</span>
                        </label>
                    </div>
                </div>

                {{-- TTL --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label for="tempat_lahir" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tempat Lahir <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                            placeholder="Contoh: Banyuwangi" required>
                    </div>
                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Lahir <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                            max="{{ now()->subYears(5)->format('Y-m-d') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                            required>
                    </div>
                </div>

                {{-- Alamat --}}
                <div class="mb-5">
                    <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">
                        Alamat Lengkap <span class="text-red-500">*</span>
                    </label>
                    <textarea name="alamat" id="alamat" rows="3"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                        placeholder="Dusun, RT/RW, Desa, Kecamatan, Kabupaten" required>{{ old('alamat') }}</textarea>
                </div>

                {{-- Asal Sekolah --}}
                <div class="mb-8">
                    <label for="asal_sekolah" class="block text-sm font-semibold text-gray-700 mb-2">
                        Asal Sekolah/TK <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <input type="text" name="asal_sekolah" id="asal_sekolah" value="{{ old('asal_sekolah') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                        placeholder="Contoh: TK Aisyiyah">
                </div>

                <h2 class="text-lg font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100">
                    👨‍👩‍👧 Data Orang Tua/Wali
                </h2>

                {{-- Nama Orang Tua --}}
                <div class="mb-5">
                    <label for="nama_orang_tua" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Orang Tua/Wali <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_orang_tua" id="nama_orang_tua" value="{{ old('nama_orang_tua') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                        placeholder="Nama lengkap ayah/ibu/wali" required>
                </div>

                {{-- Nomor WA --}}
                <div class="mb-5">
                    <label for="nomor_wa" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nomor WhatsApp <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" name="nomor_wa" id="nomor_wa" value="{{ old('nomor_wa') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                        placeholder="Contoh: 081234567890" required>
                    <p class="text-gray-400 text-sm mt-1">Kami akan menghubungi melalui nomor ini</p>
                </div>

                {{-- Email --}}
                <div class="mb-8">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        Email <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                        placeholder="contoh@email.com">
                </div>

                {{-- Submit Button --}}
                <button type="submit"
                    class="w-full bg-emerald-600 text-white py-4 rounded-lg font-bold text-lg hover:bg-emerald-700 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Kirim Pendaftaran
                </button>

                <p class="text-center text-gray-500 text-sm mt-4">
                    Dengan mengirim formulir ini, Anda menyetujui untuk dihubungi oleh pihak madrasah.
                </p>
            </form>
        </div>
    </section>
@endsection
