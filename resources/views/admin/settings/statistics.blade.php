@extends('admin.layouts.app')

@section('title', 'Pengaturan Statistik')
@section('header', 'Statistik Sekolah')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Statistik Sekolah</h2>
                <p class="text-sm text-gray-500 mt-1">Data statistik yang akan ditampilkan di homepage dengan animasi
                    counter.</p>
            </div>

            <form action="{{ route('admin.settings.statistics.update') }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Jumlah Siswa -->
                    <div>
                        <label for="stats_students" class="block text-sm font-medium text-gray-700 mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                        </path>
                                    </svg>
                                </div>
                                Jumlah Siswa
                            </div>
                        </label>
                        <input type="number" name="stats_students" id="stats_students"
                            value="{{ old('stats_students', $settings['stats_students']) }}" min="0" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        @error('stats_students')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jumlah Guru -->
                    <div>
                        <label for="stats_teachers" class="block text-sm font-medium text-gray-700 mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                </div>
                                Jumlah Guru & Staff
                            </div>
                        </label>
                        <input type="number" name="stats_teachers" id="stats_teachers"
                            value="{{ old('stats_teachers', $settings['stats_teachers']) }}" min="0" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        @error('stats_teachers')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jumlah Prestasi -->
                    <div>
                        <label for="stats_achievements" class="block text-sm font-medium text-gray-700 mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                                        </path>
                                    </svg>
                                </div>
                                Jumlah Prestasi
                            </div>
                        </label>
                        <input type="number" name="stats_achievements" id="stats_achievements"
                            value="{{ old('stats_achievements', $settings['stats_achievements']) }}" min="0" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        @error('stats_achievements')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tahun Berdiri -->
                    <div>
                        <label for="stats_years" class="block text-sm font-medium text-gray-700 mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                Tahun Pengalaman
                            </div>
                        </label>
                        <input type="number" name="stats_years" id="stats_years"
                            value="{{ old('stats_years', $settings['stats_years']) }}" min="0" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        @error('stats_years')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100">
                    <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-semibold rounded-xl hover:from-emerald-700 hover:to-teal-700 transition">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>

        <!-- Preview -->
        <div class="mt-8 bg-gradient-to-r from-emerald-600 to-teal-600 rounded-2xl p-8">
            <h3 class="text-white text-lg font-semibold mb-6 text-center">Preview di Homepage</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-4xl font-bold text-white" id="preview_students">{{ $settings['stats_students'] }}+
                    </div>
                    <div class="text-emerald-100 text-sm mt-1">Siswa Aktif</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-white" id="preview_teachers">{{ $settings['stats_teachers'] }}+
                    </div>
                    <div class="text-emerald-100 text-sm mt-1">Guru & Staff</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-white" id="preview_achievements">
                        {{ $settings['stats_achievements'] }}+</div>
                    <div class="text-emerald-100 text-sm mt-1">Prestasi</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-white" id="preview_years">{{ $settings['stats_years'] }}+</div>
                    <div class="text-emerald-100 text-sm mt-1">Tahun Pengalaman</div>
                </div>
            </div>
        </div>
    </div>
@endsection
