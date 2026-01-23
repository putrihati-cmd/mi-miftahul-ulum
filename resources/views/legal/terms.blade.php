@extends('layouts.app')

@section('title', 'Syarat dan Ketentuan')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-emerald-600 via-teal-600 to-emerald-700 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl md:text-4xl font-bold text-white">Syarat dan Ketentuan</h1>
            <p class="text-emerald-100 mt-4">Terakhir diperbarui: {{ date('d F Y') }}</p>
        </div>
    </section>

    <!-- Content -->
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
                <article
                    class="prose prose-lg max-w-none prose-headings:text-gray-900 prose-p:text-gray-600 prose-li:text-gray-600">
                    {!! $content !!}
                </article>
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-700 font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
@endsection
