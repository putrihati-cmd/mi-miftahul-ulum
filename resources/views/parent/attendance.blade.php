@extends('layouts.app')

@section('title', 'Presensi - ' . $student->name)

@section('content')
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav class="mb-6">
                <ol class="flex items-center gap-2 text-sm text-gray-600">
                    <li><a href="{{ route('parent.dashboard') }}" class="hover:text-emerald-600">Dashboard</a></li>
                    <li>/</li>
                    <li class="font-medium text-gray-900">Presensi {{ $student->name }}</li>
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

            {{-- Summary Stats --}}
            <div class="grid md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                    <div class="text-sm text-gray-600 mb-1">Hadir</div>
                    <div class="text-3xl font-bold text-green-600">{{ $summary['hadir'] }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
                    <div class="text-sm text-gray-600 mb-1">Sakit</div>
                    <div class="text-3xl font-bold text-yellow-600">{{ $summary['sakit'] }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                    <div class="text-sm text-gray-600 mb-1">Izin</div>
                    <div class="text-3xl font-bold text-blue-600">{{ $summary['izin'] }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
                    <div class="text-sm text-gray-600 mb-1">Alpha</div>
                    <div class="text-3xl font-bold text-red-600">{{ $summary['alpha'] }}</div>
                </div>
            </div>

            {{-- Attendance Table --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900">Riwayat Presensi</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hari</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($attendances as $attendance)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $attendance->date->isoFormat('D MMMM Y') }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-600">{{ $attendance->date->isoFormat('dddd') }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            $badgeColor = match ($attendance->status) {
                                                'hadir' => 'bg-green-100 text-green-800',
                                                'sakit' => 'bg-yellow-100 text-yellow-800',
                                                'izin' => 'bg-blue-100 text-blue-800',
                                                'alpha' => 'bg-red-100 text-red-800',
                                                default => 'bg-gray-100 text-gray-800',
                                            };
                                        @endphp
                                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $badgeColor }}">
                                            {{ $attendance->status_label }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $attendance->note ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada data presensi
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($attendances->hasPages())
                    <div class="p-6 border-t border-gray-200">
                        {{ $attendances->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
