@extends('layouts.app')

@section('title', 'Prestasi')

@section('content')
    {{-- Hero --}}
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">🏆 Prestasi Kami</h1>
            <p class="text-emerald-100 text-lg max-w-2xl mx-auto">
                Berbagai pencapaian membanggakan dari siswa dan madrasah kami.
            </p>
        </div>
    </section>

    {{-- Stats --}}
    <section class="py-8 bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-3 gap-4 text-center">
                <div class="py-4">
                    <p class="text-3xl font-bold text-amber-600">{{ $stats['total'] }}</p>
                    <p class="text-gray-500">Total Prestasi</p>
                </div>
                <div class="py-4">
                    <p class="text-3xl font-bold text-blue-600">{{ $stats['academic'] }}</p>
                    <p class="text-gray-500">Akademik</p>
                </div>
                <div class="py-4">
                    <p class="text-3xl font-bold text-green-600">{{ $stats['non_academic'] }}</p>
                    <p class="text-gray-500">Non-Akademik</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Filter --}}
    <section class="py-6 bg-gray-50 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('prestasi.index') }}"
                    class="px-4 py-2 rounded-full text-sm font-medium {{ !$category ? 'bg-amber-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                    Semua
                </a>
                <a href="{{ route('prestasi.index', ['category' => 'academic']) }}"
                    class="px-4 py-2 rounded-full text-sm font-medium {{ $category === 'academic' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                    📚 Akademik
                </a>
                <a href="{{ route('prestasi.index', ['category' => 'non_academic']) }}"
                    class="px-4 py-2 rounded-full text-sm font-medium {{ $category === 'non_academic' ? 'bg-green-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                    🎨 Non-Akademik
                </a>
                <a href="{{ route('prestasi.index', ['category' => 'school']) }}"
                    class="px-4 py-2 rounded-full text-sm font-medium {{ $category === 'school' ? 'bg-purple-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                    🏫 Prestasi Sekolah
                </a>
            </div>
        </div>
    </section>

    {{-- Achievements Grid --}}
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($achievements->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($achievements as $achievement)
                        <div
                            class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                            @if ($achievement->image)
                                <div class="aspect-video bg-gray-100">
                                    <img src="{{ $achievement->image_url }}" alt="{{ $achievement->title }}"
                                        class="w-full h-full object-cover">
                                </div>
                            @endif
                            <div class="p-5">
                                <div class="flex flex-wrap gap-2 mb-3">
                                    <span
                                        class="inline-block px-2 py-1 text-xs font-medium rounded-full
                                        @if ($achievement->category === 'academic') bg-blue-100 text-blue-700
                                        @elseif($achievement->category === 'non_academic') bg-green-100 text-green-700
                                        @else bg-purple-100 text-purple-700 @endif">
                                        {{ $achievement->category_label }}
                                    </span>
                                    <span
                                        class="inline-block px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700">
                                        {{ $achievement->level_label }}
                                    </span>
                                </div>
                                <h3 class="font-bold text-gray-900 mb-2">{{ $achievement->title }}</h3>
                                <p class="text-gray-600 text-sm mb-2">
                                    <span class="font-medium">{{ $achievement->participant }}</span>
                                    @if ($achievement->rank_label)
                                        • <span class="text-amber-600 font-semibold">{{ $achievement->rank_label }}</span>
                                    @endif
                                </p>
                                <p class="text-gray-500 text-xs">{{ $achievement->achieved_at->format('d M Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $achievements->appends(['category' => $category, 'level' => $level])->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <span class="text-6xl mb-4 block">🏆</span>
                    <p class="text-gray-500 text-lg">Belum ada data prestasi.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
