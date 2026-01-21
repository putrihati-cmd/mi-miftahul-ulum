@extends('layouts.app')

@section('title', $achievement->title)

@section('content')
    <div class="py-12 bg-gradient-to-b from-yellow-50 to-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav class="mb-6">
                <ol class="flex items-center gap-2 text-sm text-gray-600">
                    <li><a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a></li>
                    <li>/</li>
                    <li><a href="{{ route('prestasi.index') }}" class="hover:text-emerald-600">Prestasi</a></li>
                    <li>/</li>
                    <li class="font-medium text-gray-900">{{ Str::limit($achievement->title, 30) }}</li>
                </ol>
            </nav>

            {{-- Achievement Card --}}
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                {{-- Header with badges --}}
                <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-6 py-8 text-center">
                    <div class="flex justify-center gap-3 mb-4">
                        @php
                            $categoryColor = match ($achievement->category) {
                                'academic' => 'bg-blue-100 text-blue-800',
                                'non_academic' => 'bg-green-100 text-green-800',
                                'school' => 'bg-purple-100 text-purple-800',
                                default => 'bg-gray-100 text-gray-800',
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $categoryColor }}">
                            {{ $achievement->category_label }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-white text-gray-800">
                            {{ $achievement->level_label }}
                        </span>
                    </div>

                    {{-- Trophy Icon --}}
                    <div class="text-6xl mb-4">
                        @if ($achievement->rank === 'juara_1')
                            🥇
                        @elseif($achievement->rank === 'juara_2')
                            🥈
                        @elseif($achievement->rank === 'juara_3')
                            🥉
                        @else
                            🏆
                        @endif
                    </div>

                    <h1 class="text-3xl font-bold text-white mb-2">{{ $achievement->title }}</h1>
                    <p class="text-yellow-100">{{ $achievement->rank_label }}</p>
                </div>

                {{-- Content --}}
                <div class="p-6">
                    {{-- Image --}}
                    @if ($achievement->image)
                        <div class="mb-6">
                            <img src="{{ $achievement->image_url }}" alt="{{ $achievement->title }}"
                                class="w-full rounded-xl shadow-md">
                        </div>
                    @endif

                    {{-- Details Grid --}}
                    <div class="grid md:grid-cols-2 gap-6 mb-6">
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div
                                    class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-xl flex-shrink-0">
                                    👤</div>
                                <div>
                                    <div class="text-sm text-gray-500">Peserta/Tim</div>
                                    <div class="font-semibold text-gray-900">{{ $achievement->participant }}</div>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div
                                    class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center text-xl flex-shrink-0">
                                    🏅</div>
                                <div>
                                    <div class="text-sm text-gray-500">Kompetisi</div>
                                    <div class="font-semibold text-gray-900">{{ $achievement->competition }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            @if ($achievement->organizer)
                                <div class="flex items-start gap-3">
                                    <div
                                        class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center text-xl flex-shrink-0">
                                        🏢</div>
                                    <div>
                                        <div class="text-sm text-gray-500">Penyelenggara</div>
                                        <div class="font-semibold text-gray-900">{{ $achievement->organizer }}</div>
                                    </div>
                                </div>
                            @endif

                            <div class="flex items-start gap-3">
                                <div
                                    class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center text-xl flex-shrink-0">
                                    📅</div>
                                <div>
                                    <div class="text-sm text-gray-500">Tanggal</div>
                                    <div class="font-semibold text-gray-900">
                                        {{ $achievement->achieved_at?->isoFormat('D MMMM Y') ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Description --}}
                    @if ($achievement->description)
                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="font-bold text-gray-900 mb-3">Deskripsi</h3>
                            <div class="prose max-w-none text-gray-600">
                                {!! nl2br(e($achievement->description)) !!}
                            </div>
                        </div>
                    @endif

                    {{-- Share --}}
                    <div class="border-t border-gray-200 pt-6 mt-6">
                        <div class="flex items-center justify-between">
                            <a href="{{ route('prestasi.index') }}"
                                class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Lihat Semua Prestasi
                            </a>

                            <div class="flex items-center gap-2">
                                <span class="text-sm text-gray-500">Bagikan:</span>
                                <a href="https://wa.me/?text={{ urlencode($achievement->title . ' - ' . url()->current()) }}"
                                    target="_blank"
                                    class="w-8 h-8 bg-green-500 text-white rounded-full flex items-center justify-center hover:bg-green-600">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                    </svg>
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                    target="_blank"
                                    class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M18.77 7.46H14.5v-1.9c0-.9.6-1.1 1-1.1h3V.5h-4.33C10.24.5 9.5 3.44 9.5 5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4z" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
