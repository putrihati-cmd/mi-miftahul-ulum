@extends('layouts.app')

@section('title', $document->title)

@section('content')
    <div class="py-12 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav class="mb-6">
                <ol class="flex items-center gap-2 text-sm text-gray-600">
                    <li><a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a></li>
                    <li>/</li>
                    <li><a href="{{ route('kurikulum.documents') }}" class="hover:text-emerald-600">Dokumen Kurikulum</a></li>
                    <li>/</li>
                    <li class="font-medium text-gray-900">{{ Str::limit($document->title, 30) }}</li>
                </ol>
            </nav>

            {{-- Document Header --}}
            <div class="mb-8">
                <span class="inline-block px-3 py-1 bg-emerald-100 text-emerald-800 text-sm font-medium rounded-full mb-4">
                    {{ $document->type_label }}
                </span>
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $document->title }}</h1>
                @if ($document->description)
                    <p class="text-lg text-gray-600">{{ $document->description }}</p>
                @endif
                <p class="text-sm text-gray-500 mt-4">Diperbarui {{ $document->updated_at->isoFormat('D MMMM Y') }}</p>
            </div>

            {{-- Document Content --}}
            @if ($document->content)
                <div class="prose max-w-none">
                    {!! $document->content !!}
                </div>
            @endif

            @if ($document->file)
                <div class="mt-8 p-6 bg-gray-50 rounded-xl border border-gray-200">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center text-2xl">📄</div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900">Download Dokumen</h3>
                            <p class="text-sm text-gray-600">Format PDF</p>
                        </div>
                        <a href="{{ asset($document->file) }}" target="_blank"
                            class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">
                            Download
                        </a>
                    </div>
                </div>
            @endif

            {{-- Back Link --}}
            <div class="mt-8">
                <a href="{{ route('kurikulum.documents') }}"
                    class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Dokumen
                </a>
            </div>
        </div>
    </div>
@endsection
