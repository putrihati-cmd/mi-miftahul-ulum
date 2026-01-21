@extends('layouts.app')

@section('title', 'Nilai - ' . $student->name)

@section('content')
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav class="mb-6">
                <ol class="flex items-center gap-2 text-sm text-gray-600">
                    <li><a href="{{ route('parent.dashboard') }}" class="hover:text-emerald-600">Dashboard</a></li>
                    <li>/</li>
                    <li class="font-medium text-gray-900">Nilai {{ $student->name }}</li>
                </ol>
            </nav>

            {{-- Student Info --}}
            <div class="bg-white rounded-xl shadow-lg p-6 mb-6 border border-gray-200">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center text-3xl">
                        {{ $student->gender === 'L' ? '👦' : '👧' }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $student->name }}</h1>
                        <p class="text-gray-600">Kelas {{ $student->grade }}{{ $student->class_name }} • NISN:
                            {{ $student->nisn }}</p>
                    </div>
                </div>
            </div>

            {{-- Grades by Year/Semester --}}
            @forelse($grades as $year => $semesters)
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Tahun Ajaran {{ $year }}/{{ $year + 1 }}
                    </h2>

                    @foreach ($semesters as $semester => $gradeList)
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 mb-4">
                            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-4">
                                <h3 class="text-xl font-bold text-white">Semester {{ ucfirst($semester) }}</h3>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mata
                                                Pelajaran</th>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                                Harian</th>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                                UTS</th>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                                UAS</th>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                                Nilai Akhir</th>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                                Predikat</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach ($gradeList as $grade)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                                    {{ $grade->subject }}</td>
                                                <td class="px-6 py-4 text-center text-sm text-gray-600">
                                                    {{ $grade->daily_average ?? '-' }}</td>
                                                <td class="px-6 py-4 text-center text-sm text-gray-600">
                                                    {{ $grade->uts ?? '-' }}</td>
                                                <td class="px-6 py-4 text-center text-sm text-gray-600">
                                                    {{ $grade->uas ?? '-' }}</td>
                                                <td class="px-6 py-4 text-center">
                                                    <span
                                                        class="text-lg font-bold text-emerald-600">{{ $grade->final_score ?? '-' }}</span>
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    @php
                                                        $predicateColor = match ($grade->predicate) {
                                                            'A' => 'bg-green-100 text-green-800',
                                                            'B' => 'bg-blue-100 text-blue-800',
                                                            'C' => 'bg-yellow-100 text-yellow-800',
                                                            'D' => 'bg-orange-100 text-orange-800',
                                                            'E' => 'bg-red-100 text-red-800',
                                                            default => 'bg-gray-100 text-gray-800',
                                                        };
                                                    @endphp
                                                    <span
                                                        class="px-3 py-1 rounded-full text-xs font-bold {{ $predicateColor }}">
                                                        {{ $grade->predicate }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            @empty
                <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                    <div class="text-6xl mb-4">📝</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Nilai</h3>
                    <p class="text-gray-600">Data nilai siswa belum tersedia.</p>
                </div>
            @endforelse

            {{-- Back --}}
            <div class="mt-8">
                <a href="{{ route('parent.dashboard') }}"
                    class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
@endsection
