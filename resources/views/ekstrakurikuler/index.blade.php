@extends('layouts.app')

@section('title', 'Ekstrakurikuler')

@section('content')
    {{-- Hero --}}
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">🎯 Ekstrakurikuler</h1>
            <p class="text-emerald-100 text-lg max-w-2xl mx-auto">
                Beragam kegiatan untuk mengembangkan bakat, minat, dan karakter siswa di luar jam pelajaran.
            </p>
        </div>
    </section>

    {{-- Featured --}}
    @if ($featured->count())
        <section class="py-12 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">⭐ Ekskul Unggulan</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($featured as $ekskul)
                        <a href="{{ route('ekskul.show', $ekskul) }}" class="group">
                            <div
                                class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100 hover:shadow-lg transition-shadow">
                                <div class="text-4xl mb-4">{{ $ekskul->icon ?? '🎯' }}</div>
                                <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                                    {{ $ekskul->name }}</h3>
                                @if ($ekskul->schedule)
                                    <p class="text-gray-500 text-sm mt-2">📅 {{ $ekskul->schedule }}</p>
                                @endif
                                @if ($ekskul->coach)
                                    <p class="text-blue-600 text-sm mt-1">👨‍🏫 {{ $ekskul->coach }}</p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- All Ekstrakurikuler --}}
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">Semua Ekstrakurikuler</h2>

            @if ($extracurriculars->count())
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach ($extracurriculars as $ekskul)
                        <a href="{{ route('ekskul.show', $ekskul) }}" class="group">
                            <div
                                class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 text-center hover:shadow-md transition-shadow">
                                <div class="text-3xl mb-3">{{ $ekskul->icon ?? '🎯' }}</div>
                                <h3 class="font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">
                                    {{ $ekskul->name }}</h3>
                                @if ($ekskul->schedule)
                                    <p class="text-gray-500 text-xs mt-2">{{ $ekskul->schedule }}</p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16">
                    <span class="text-6xl mb-4 block">🎨</span>
                    <p class="text-gray-500 text-lg">Belum ada data ekstrakurikuler.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
