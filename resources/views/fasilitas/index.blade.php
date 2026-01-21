@extends('layouts.app')

@section('title', 'Fasilitas & Sarana Prasarana')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">🏫 Fasilitas & Sarana Prasarana</h1>
            <p class="text-emerald-100 text-lg max-w-2xl mx-auto">
                Fasilitas lengkap untuk mendukung proses belajar mengajar yang berkualitas
            </p>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-8 bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="text-center p-4 bg-emerald-50 rounded-xl">
                    <div class="text-3xl font-bold text-emerald-600">{{ $stats['total'] }}</div>
                    <div class="text-sm text-gray-600">Total Fasilitas</div>
                </div>
                <div class="text-center p-4 bg-blue-50 rounded-xl">
                    <div class="text-3xl font-bold text-blue-600">{{ $stats['available'] }}</div>
                    <div class="text-sm text-gray-600">Tersedia</div>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-xl">
                    <div class="text-3xl font-bold text-green-600">{{ $stats['baik'] }}</div>
                    <div class="text-sm text-gray-600">Kondisi Baik</div>
                </div>
                <div class="text-center p-4 bg-yellow-50 rounded-xl">
                    <div class="text-3xl font-bold text-yellow-600">{{ $stats['perlu_perbaikan'] }}</div>
                    <div class="text-sm text-gray-600">Perlu Perbaikan</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="py-4 bg-gray-50 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap gap-2 justify-center">
                <a href="{{ route('fasilitas.index') }}"
                    class="px-4 py-2 rounded-full text-sm font-medium transition {{ !request('type') ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700 hover:bg-emerald-50' }}">
                    Semua
                </a>
                @foreach ($types as $key => $label)
                    <a href="{{ route('fasilitas.index', ['type' => $key]) }}"
                        class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('type') == $key ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700 hover:bg-emerald-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Facilities List -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($facilities->isEmpty())
                <div class="text-center py-12">
                    <div class="text-6xl mb-4">🏫</div>
                    <h3 class="text-xl font-semibold text-gray-700">Belum ada data fasilitas</h3>
                    <p class="text-gray-500">Data fasilitas akan segera ditambahkan.</p>
                </div>
            @else
                @foreach ($groupedFacilities as $type => $items)
                    <div class="mb-12">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                            @switch($type)
                                @case('ruangan')
                                    <span class="text-3xl mr-3">🏛️</span>
                                @break

                                @case('peralatan')
                                    <span class="text-3xl mr-3">🔧</span>
                                @break

                                @case('area')
                                    <span class="text-3xl mr-3">🌳</span>
                                @break

                                @case('kendaraan')
                                    <span class="text-3xl mr-3">🚐</span>
                                @break

                                @default
                                    <span class="text-3xl mr-3">📦</span>
                            @endswitch
                            {{ $items->first()->type_label }}
                        </h2>

                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($items as $facility)
                                <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden">
                                    @if ($facility->photo)
                                        <div class="h-48 bg-gray-200">
                                            <img src="{{ $facility->photo_url }}" alt="{{ $facility->name }}"
                                                class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        <div
                                            class="h-48 bg-gradient-to-br from-emerald-100 to-teal-100 flex items-center justify-center">
                                            <span class="text-6xl">
                                                @switch($type)
                                                    @case('ruangan')
                                                        🏛️
                                                    @break

                                                    @case('peralatan')
                                                        🔧
                                                    @break

                                                    @case('area')
                                                        🌳
                                                    @break

                                                    @case('kendaraan')
                                                        🚐
                                                    @break

                                                    @default
                                                        📦
                                                @endswitch
                                            </span>
                                        </div>
                                    @endif

                                    <div class="p-5">
                                        <div class="flex items-start justify-between mb-2">
                                            <h3 class="font-bold text-lg text-gray-800">{{ $facility->name }}</h3>
                                            <span
                                                class="px-2 py-1 text-xs rounded-full font-medium
                                                @if ($facility->condition == 'baik') bg-green-100 text-green-700
                                                @elseif($facility->condition == 'rusak_ringan') bg-yellow-100 text-yellow-700
                                                @else bg-red-100 text-red-700 @endif">
                                                {{ $facility->condition_label }}
                                            </span>
                                        </div>

                                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                            {{ $facility->description ?? 'Tidak ada deskripsi.' }}
                                        </p>

                                        <div class="flex flex-wrap gap-2 text-sm text-gray-500">
                                            @if ($facility->quantity > 1)
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                                                    </svg>
                                                    {{ $facility->quantity }} unit
                                                </span>
                                            @endif
                                            @if ($facility->capacity)
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    Kapasitas {{ $facility->capacity }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>
@endsection
