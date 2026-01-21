@extends('layouts.app')

@section('title', 'Portal Orang Tua')

@section('content')
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">👋 Selamat Datang, {{ $guardian->name }}</h1>
                <p class="text-gray-600 mt-1">Portal Orang Tua - MI Miftahul Ulum Tegalsari</p>
            </div>

            {{-- Quick Stats --}}
            <div class="grid md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Total Anak</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $students->count() }}</p>
                        </div>
                        <div class="text-3xl">👨‍👩‍👧‍👦</div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <p class="text-2xl font-bold text-green-600">Aktif</p>
                        </div>
                        <div class="text-3xl">✅</div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Hubungan</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $guardian->relation_label }}</p>
                        </div>
                        <div class="text-3xl">👤</div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Kontak</p>
                            <p class="text-lg font-bold text-gray-900">{{ $guardian->phone }}</p>
                        </div>
                        <div class="text-3xl">📞</div>
                    </div>
                </div>
            </div>

            {{-- Children Cards --}}
            @foreach ($statistics as $stat)
                @php $student = $stat['student']; @endphp
                <div class="bg-white rounded-xl shadow-lg mb-6 overflow-hidden border border-gray-200">
                    <div class="bg-gradient-to-r from-emerald-500 to-teal-500 p-6">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-3xl">
                                {{ $student->gender === 'L' ? '👦' : '👧' }}
                            </div>
                            <div class="flex-1">
                                <h2 class="text-2xl font-bold text-white">{{ $student->name }}</h2>
                                <p class="text-emerald-100">Kelas {{ $student->grade }}{{ $student->class_name }} • NISN:
                                    {{ $student->nisn }}</p>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('parent.attendance', $student->id) }}"
                                    class="px-4 py-2 bg-white text-emerald-600 rounded-lg hover:bg-emerald-50 font-medium text-sm">
                                    📊 Presensi
                                </a>
                                <a href="{{ route('parent.grades', $student->id) }}"
                                    class="px-4 py-2 bg-white text-emerald-600 rounded-lg hover:bg-emerald-50 font-medium text-sm">
                                    📝 Nilai
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            {{-- Presensi Bulan Ini --}}
                            <div>
                                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                    <span>📅</span> Presensi Bulan Ini
                                </h3>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-gray-600">Hadir</span>
                                            <span
                                                class="text-2xl font-bold text-green-600">{{ $stat['attendance']['hadir'] }}</span>
                                        </div>
                                    </div>
                                    <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-gray-600">Sakit</span>
                                            <span
                                                class="text-2xl font-bold text-yellow-600">{{ $stat['attendance']['sakit'] }}</span>
                                        </div>
                                    </div>
                                    <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-gray-600">Izin</span>
                                            <span
                                                class="text-2xl font-bold text-blue-600">{{ $stat['attendance']['izin'] }}</span>
                                        </div>
                                    </div>
                                    <div class="bg-red-50 rounded-lg p-4 border border-red-200">
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-gray-600">Alpha</span>
                                            <span
                                                class="text-2xl font-bold text-red-600">{{ $stat['attendance']['alpha'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Nilai Terbaru --}}
                            <div>
                                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                    <span>📝</span> Nilai Terbaru
                                </h3>
                                @if ($stat['latest_grades']->count() > 0)
                                    <div class="space-y-2">
                                        @foreach ($stat['latest_grades'] as $grade)
                                            <div
                                                class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                                                <div class="flex-1">
                                                    <div class="font-medium text-gray-900 text-sm">{{ $grade->subject }}
                                                    </div>
                                                    <div class="text-xs text-gray-500">{{ $grade->semester_label }}
                                                        {{ $grade->year }}</div>
                                                </div>
                                                <div class="text-right">
                                                    <div class="text-2xl font-bold text-emerald-600">
                                                        {{ $grade->final_score ?? '-' }}</div>
                                                    <div class="text-xs text-gray-500">{{ $grade->predicate }}</div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-sm text-gray-500 text-center py-8">Belum ada nilai tersedia</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Quick Actions --}}
            <div class="grid md:grid-cols-3 gap-6 mt-8">
                <a href="{{ route('parent.messages') }}"
                    class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-6 border border-gray-200 group">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-2xl group-hover:bg-blue-200 transition">
                            💬</div>
                        <div>
                            <h3 class="font-bold text-gray-900 group-hover:text-blue-600 transition">Komunikasi Guru</h3>
                            <p class="text-sm text-gray-600">Hubungi wali kelas</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('kurikulum.calendar') }}"
                    class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-6 border border-gray-200 group">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center text-2xl group-hover:bg-purple-200 transition">
                            📅</div>
                        <div>
                            <h3 class="font-bold text-gray-900 group-hover:text-purple-600 transition">Kalender Akademik
                            </h3>
                            <p class="text-sm text-gray-600">Jadwal kegiatan</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('kurikulum.index') }}"
                    class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-6 border border-gray-200 group">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center text-2xl group-hover:bg-green-200 transition">
                            📚</div>
                        <div>
                            <h3 class="font-bold text-gray-900 group-hover:text-green-600 transition">Kurikulum</h3>
                            <p class="text-sm text-gray-600">Struktur pelajaran</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
@endsection
