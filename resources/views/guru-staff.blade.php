@extends('layouts.app')

@section('title', 'Guru & Staff')

@section('content')
    {{-- Hero --}}
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Guru & Tenaga Kependidikan</h1>
            <p class="text-emerald-100 text-lg max-w-2xl mx-auto">
                Tim pendidik profesional yang berdedikasi untuk membimbing generasi penerus dengan nilai-nilai Islam.
            </p>
        </div>
    </section>

    {{-- Kepala Sekolah --}}
    @if ($kepalaSekolah)
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl mx-auto bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl p-8 md:p-12">
                    <div class="flex flex-col md:flex-row items-center gap-8">
                        <div class="flex-shrink-0">
                            @if ($kepalaSekolah->photo)
                                <img src="{{ $kepalaSekolah->photo_url }}" alt="{{ $kepalaSekolah->name }}"
                                    class="w-40 h-40 rounded-full object-cover border-4 border-white shadow-lg">
                            @else
                                <div
                                    class="w-40 h-40 rounded-full bg-emerald-200 flex items-center justify-center text-emerald-600 text-5xl font-bold">
                                    {{ substr($kepalaSekolah->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <div class="text-center md:text-left">
                            <span class="inline-block bg-emerald-600 text-white text-sm px-3 py-1 rounded-full mb-2">Kepala
                                Madrasah</span>
                            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">{{ $kepalaSekolah->name }}</h2>
                            <p class="text-emerald-700 font-medium mb-4">{{ $kepalaSekolah->education }}</p>
                            @if ($kepalaSekolah->bio)
                                <p class="text-gray-600 leading-relaxed">{{ $kepalaSekolah->bio }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Guru --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 text-center mb-12">Tim Pengajar Kami</h2>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($guru as $teacher)
                    <div
                        class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow group">
                        <div class="aspect-square bg-gray-100 relative overflow-hidden">
                            @if ($teacher->photo)
                                <img src="{{ $teacher->photo_url }}" alt="{{ $teacher->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div
                                    class="w-full h-full flex items-center justify-center bg-gradient-to-br from-emerald-100 to-teal-100 text-emerald-600 text-4xl font-bold">
                                    {{ substr($teacher->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <div class="p-4 text-center">
                            <h3 class="font-semibold text-gray-900 mb-1">{{ $teacher->name }}</h3>
                            <p class="text-emerald-600 text-sm">{{ $teacher->position }}</p>
                            <p class="text-gray-500 text-xs mt-1">{{ $teacher->education }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($guru->isEmpty())
                <div class="text-center py-12">
                    <p class="text-gray-500">Data guru belum tersedia.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
