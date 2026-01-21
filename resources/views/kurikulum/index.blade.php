@extends('layouts.app')

@section('title', 'Struktur Kurikulum')

@section('content')
    {{-- Hero --}}
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">📚 Struktur Kurikulum</h1>
            <p class="text-emerald-100 text-lg max-w-2xl mx-auto">
                Kurikulum Merdeka Belajar terintegrasi dengan nilai-nilai kepesantrenan
                untuk membentuk generasi yang cerdas dan berakhlak mulia.
            </p>
            <div class="flex justify-center gap-4 mt-6">
                <a href="{{ route('kurikulum.calendar') }}"
                    class="px-6 py-2 bg-white text-emerald-700 font-semibold rounded-lg hover:bg-emerald-50 transition">
                    📅 Kalender Akademik
                </a>
                <a href="{{ route('kurikulum.documents') }}"
                    class="px-6 py-2 bg-emerald-800 text-white rounded-lg hover:bg-emerald-900 transition">
                    📄 Dokumen Kurikulum
                </a>
            </div>
        </div>
    </section>

    {{-- Struktur per Kelas --}}
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @forelse($structures as $grade => $subjects)
                <div class="mb-12">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-emerald-100">
                        <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-4">
                            <h2 class="text-2xl font-bold text-white">Kelas {{ $grade }}</h2>
                            <p class="text-emerald-50 text-sm">Total: {{ $subjects->sum('hours_per_week') }} jam per minggu
                            </p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mata
                                            Pelajaran</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                            Jam/Minggu</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($subjects as $index => $subject)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ $index + 1 }}</td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $subject->subject }}</div>
                                                @if ($subject->description)
                                                    <div class="text-sm text-gray-500">{{ $subject->description }}</div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                @php
                                                    $badgeColor = match ($subject->type) {
                                                        'wajib' => 'bg-blue-100 text-blue-800',
                                                        'muatan_lokal' => 'bg-purple-100 text-purple-800',
                                                        'kepesantrenan' => 'bg-emerald-100 text-emerald-800',
                                                        default => 'bg-gray-100 text-gray-800',
                                                    };
                                                @endphp
                                                <span
                                                    class="px-3 py-1 rounded-full text-xs font-medium {{ $badgeColor }}">
                                                    {{ $subject->type_label }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span
                                                    class="text-lg font-bold text-emerald-600">{{ $subject->hours_per_week }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50">
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-right font-semibold text-gray-900">Total
                                            Jam Pelajaran:</td>
                                        <td class="px-6 py-4 text-center">
                                            <span
                                                class="text-xl font-bold text-emerald-600">{{ $subjects->sum('hours_per_week') }}</span>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-16">
                    <p class="text-gray-500 text-lg">Belum ada data struktur kurikulum.</p>
                </div>
            @endforelse

            {{-- Info Tambahan --}}
            <div class="grid md:grid-cols-3 gap-6 mt-12">
                <div class="bg-blue-50 rounded-xl p-6 border border-blue-100">
                    <div class="text-3xl mb-3">📖</div>
                    <h3 class="font-bold text-gray-900 mb-2">Kurikulum Wajib</h3>
                    <p class="text-sm text-gray-600">Mengikuti standar Kurikulum Merdeka dari Kemendikbud</p>
                </div>
                <div class="bg-purple-50 rounded-xl p-6 border border-purple-100">
                    <div class="text-3xl mb-3">🌍</div>
                    <h3 class="font-bold text-gray-900 mb-2">Muatan Lokal</h3>
                    <p class="text-sm text-gray-600">Bahasa Arab untuk persiapan studi agama Islam</p>
                </div>
                <div class="bg-emerald-50 rounded-xl p-6 border border-emerald-100">
                    <div class="text-3xl mb-3">🕌</div>
                    <h3 class="font-bold text-gray-900 mb-2">Kepesantrenan</h3>
                    <p class="text-sm text-gray-600">Tahfidz Quran & Akhlak untuk pembentukan karakter</p>
                </div>
            </div>
        </div>
    </section>
@endsection
