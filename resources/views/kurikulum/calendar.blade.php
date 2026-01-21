@extends('layouts.app')

@section('title', 'Kalender Akademik')

@section('content')
    {{-- Hero --}}
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">📅 Kalender Akademik 2026/2027</h1>
            <p class="text-emerald-100 text-lg max-w-2xl mx-auto">
                Jadwal kegiatan akademik dan non-akademik MI Miftahul Ulum Tegalsari
            </p>
        </div>
    </section>

    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-8">
                {{-- Timeline Events --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Timeline Kegiatan</h2>

                        <div class="space-y-6">
                            @forelse($events as $event)
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0 w-16 text-center">
                                        <div class="bg-gray-100 rounded-lg py-2">
                                            <div class="text-xs text-gray-500 uppercase">
                                                {{ $event->start_date->format('M') }}</div>
                                            <div class="text-2xl font-bold text-gray-900">
                                                {{ $event->start_date->format('d') }}</div>
                                        </div>
                                    </div>

                                    <div class="flex-1 border-l-4 pl-4" style="border-color: {{ $event->color }}">
                                        <div class="flex items-start justify-between">
                                            <div>
                                                <h3 class="font-bold text-gray-900 mb-1">{{ $event->title }}</h3>
                                                @if ($event->description)
                                                    <p class="text-sm text-gray-600 mb-2">{{ $event->description }}</p>
                                                @endif
                                                <div class="flex items-center gap-3 text-xs text-gray-500">
                                                    <span>{{ $event->start_date->isoFormat('D MMM Y') }}</span>
                                                    @if ($event->end_date)
                                                        <span>-</span>
                                                        <span>{{ $event->end_date->isoFormat('D MMM Y') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <span class="px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap"
                                                style="background-color: {{ $event->color }}22; color: {{ $event->color }}">
                                                {{ $event->type_label }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-8">Belum ada kegiatan akademik.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="space-y-6">
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                        <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <span>⏰</span> Akan Datang
                        </h3>
                        <div class="space-y-3">
                            @forelse($upcoming as $event)
                                <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                                    <div class="font-medium text-gray-900 text-sm">{{ $event->title }}</div>
                                    <div class="text-xs text-gray-500 mt-1">{{ $event->start_date->diffForHumans() }}</div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 text-center py-4">Tidak ada kegiatan mendatang</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                        <h3 class="font-bold text-gray-900 mb-4">Keterangan</h3>
                        <div class="space-y-2">
                            @foreach (['semester' => '#3b82f6', 'libur' => '#ef4444', 'ujian' => '#f59e0b', 'ppdb' => '#10b981', 'kegiatan' => '#8b5cf6'] as $type => $color)
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full" style="background-color: {{ $color }}"></div>
                                    <span
                                        class="text-sm text-gray-600 capitalize">{{ ucwords(str_replace('_', ' ', $type)) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
