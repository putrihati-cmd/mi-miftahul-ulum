@extends('layouts.app')

@section('title', 'Galeri Kegiatan')

@section('content')
    {{-- Hero --}}
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">📷 Galeri Kegiatan</h1>
            <p class="text-emerald-100 text-lg max-w-2xl mx-auto">
                Dokumentasi momen-momen berharga dari berbagai kegiatan di MI Miftahul Ulum Tegalsari.
            </p>
        </div>
    </section>

    {{-- Gallery Grid --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($galleries->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($galleries as $gallery)
                        <a href="{{ route('galeri.show', $gallery) }}" class="group">
                            <div
                                class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow">
                                <div class="aspect-video bg-gray-200 relative overflow-hidden">
                                    @if ($gallery->cover_url)
                                        <img src="{{ $gallery->cover_url }}" alt="{{ $gallery->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div
                                            class="w-full h-full flex items-center justify-center bg-gradient-to-br from-purple-100 to-indigo-100">
                                            <svg class="w-16 h-16 text-purple-300" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div
                                        class="absolute bottom-2 right-2 bg-black/70 text-white text-xs px-2 py-1 rounded-full">
                                        📷 {{ $gallery->images_count ?? $gallery->images->count() }} foto
                                    </div>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-semibold text-gray-900 group-hover:text-purple-600 transition-colors">
                                        {{ $gallery->title }}</h3>
                                    @if ($gallery->event_date)
                                        <p class="text-gray-500 text-sm mt-1">{{ $gallery->event_date->format('d M Y') }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $galleries->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    <p class="text-gray-500 text-lg">Belum ada galeri kegiatan.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
