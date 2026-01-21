@extends('layouts.app')

@section('title', $gallery->title)

@section('content')
    {{-- Breadcrumb --}}
    <div class="bg-gray-100 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center gap-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a>
                <span>›</span>
                <a href="{{ route('galeri.index') }}" class="hover:text-emerald-600">Galeri</a>
                <span>›</span>
                <span class="text-gray-900 font-medium">{{ Str::limit($gallery->title, 30) }}</span>
            </nav>
        </div>
    </div>

    {{-- Header --}}
    <section class="bg-white py-8 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $gallery->title }}</h1>
            @if ($gallery->event_date)
                <p class="text-gray-500">📅 {{ $gallery->event_date->format('d F Y') }}</p>
            @endif
            @if ($gallery->description)
                <p class="text-gray-600 mt-4 max-w-3xl">{{ $gallery->description }}</p>
            @endif
        </div>
    </section>

    {{-- Gallery Grid --}}
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($gallery->images->count())
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach ($gallery->images as $image)
                        <a href="{{ $image->image_url }}" target="_blank" class="group">
                            <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden">
                                <img src="{{ $image->image_url }}" alt="{{ $image->caption ?? $gallery->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>
                            @if ($image->caption)
                                <p class="text-gray-600 text-sm mt-2 text-center">{{ $image->caption }}</p>
                            @endif
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-gray-500">Belum ada foto di galeri ini.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Back --}}
    <section class="py-8 bg-white border-t">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <a href="{{ route('galeri.index') }}"
                class="inline-flex items-center gap-2 text-purple-600 hover:text-purple-700 font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Kembali ke Galeri
            </a>
        </div>
    </section>
@endsection
