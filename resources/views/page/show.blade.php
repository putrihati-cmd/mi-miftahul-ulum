@extends('layouts.app')

@section('title', $page->title)

@section('content')
    {{-- Page Header --}}
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $page->title }}</h1>
        </div>
    </section>

    {{-- Breadcrumb --}}
    <div class="bg-gray-100 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center gap-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a>
                <span>›</span>
                <span class="text-gray-900 font-medium">{{ $page->title }}</span>
            </nav>
        </div>
    </div>

    {{-- Page Content --}}
    <article class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose prose-lg prose-emerald max-w-none">
                {!! $page->body !!}
            </div>
        </div>
    </article>
@endsection
