@extends('layouts.app')

@section('title', 'Dokumen Kurikulum')

@section('content')
    {{-- Hero --}}
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">📄 Dokumen Kurikulum</h1>
            <p class="text-emerald-100 text-lg max-w-2xl mx-auto">
                Dokumen perencanaan dan pelaksanaan kurikulum MI Miftahul Ulum Tegalsari
            </p>
        </div>
    </section>

    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @forelse($documents as $type => $docs)
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ $docs->first()->type_label }}</h2>
                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach ($docs as $doc)
                            <a href="{{ route('kurikulum.document', $doc->slug) }}"
                                class="block bg-white rounded-xl shadow-md hover:shadow-xl transition p-6 border border-gray-200 group">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center text-2xl group-hover:bg-emerald-200 transition">
                                            📋</div>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-900 mb-2 group-hover:text-emerald-600 transition">
                                            {{ $doc->title }}</h3>
                                        @if ($doc->description)
                                            <p class="text-sm text-gray-600 mb-3">{{ $doc->description }}</p>
                                        @endif
                                        <div class="flex items-center gap-2 text-xs text-gray-500">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Diperbarui {{ $doc->updated_at->diffForHumans() }}
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <svg class="w-6 h-6 text-gray-400 group-hover:text-emerald-600 transition"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-16">
                    <p class="text-gray-500 text-lg">Belum ada dokumen kurikulum.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
