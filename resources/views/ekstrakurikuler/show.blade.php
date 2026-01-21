@extends('layouts.app')

@section('title', $extracurricular->name)

@section('content')
    {{-- Breadcrumb --}}
    <div class="bg-gray-100 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center gap-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a>
                <span>›</span>
                <a href="{{ route('ekskul.index') }}" class="hover:text-emerald-600">Ekstrakurikuler</a>
                <span>›</span>
                <span class="text-gray-900 font-medium">{{ $extracurricular->name }}</span>
            </nav>
        </div>
    </div>

    {{-- Header --}}
    <section class="py-12 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6 mb-6">
                <div class="w-20 h-20 bg-blue-100 rounded-xl flex items-center justify-center text-4xl">
                    {{ $extracurricular->icon ?? '🎯' }}
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $extracurricular->name }}</h1>
                    @if ($extracurricular->coach)
                        <p class="text-blue-600 mt-1">👨‍🏫 Pembina: {{ $extracurricular->coach }}</p>
                    @endif
                </div>
            </div>

            @if ($extracurricular->image)
                <div class="aspect-video bg-gray-100 rounded-xl overflow-hidden mb-8">
                    <img src="{{ $extracurricular->image_url }}" alt="{{ $extracurricular->name }}"
                        class="w-full h-full object-cover">
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                @if ($extracurricular->schedule)
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-gray-500 text-sm">Jadwal Latihan</p>
                        <p class="font-semibold text-gray-900">{{ $extracurricular->schedule }}</p>
                    </div>
                @endif
                @if ($extracurricular->coach)
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-gray-500 text-sm">Pembina</p>
                        <p class="font-semibold text-gray-900">{{ $extracurricular->coach }}</p>
                    </div>
                @endif
                @if ($extracurricular->max_participants)
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-gray-500 text-sm">Kuota Peserta</p>
                        <p class="font-semibold text-gray-900">{{ $extracurricular->max_participants }} siswa</p>
                    </div>
                @endif
            </div>

            @if ($extracurricular->description)
                <div class="prose max-w-none">
                    {!! nl2br(e($extracurricular->description)) !!}
                </div>
            @endif
        </div>
    </section>

    {{-- Other Ekskul --}}
    @if ($others->count())
        <section class="py-12 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Ekstrakurikuler Lainnya</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach ($others as $other)
                        <a href="{{ route('ekskul.show', $other) }}" class="group">
                            <div
                                class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center hover:shadow-md transition-shadow">
                                <div class="text-2xl mb-2">{{ $other->icon ?? '🎯' }}</div>
                                <h3 class="font-medium text-gray-900 group-hover:text-blue-600 text-sm">{{ $other->name }}
                                </h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
