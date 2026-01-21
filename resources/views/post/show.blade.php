@extends('layouts.app')

@section('title', $post->title)

@section('content')
    {{-- Article Header --}}
    <section class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block bg-white/20 backdrop-blur-sm text-sm font-medium px-3 py-1 rounded-full mb-4">
                {{ $post->type_label }}
            </span>
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 leading-tight">{{ $post->title }}</h1>
            <p class="text-emerald-100">{{ $post->published_at->translatedFormat('l, d F Y') }}</p>
        </div>
    </section>

    {{-- Breadcrumb --}}
    <div class="bg-gray-100 border-b">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center gap-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a>
                <span>›</span>
                @if ($post->type === 'story')
                    <a href="{{ route('cerita.index') }}" class="hover:text-emerald-600">Cerita</a>
                @elseif($post->type === 'article')
                    <a href="{{ route('artikel.index') }}" class="hover:text-emerald-600">Artikel</a>
                @else
                    <a href="{{ route('pengumuman.index') }}" class="hover:text-emerald-600">Pengumuman</a>
                @endif
                <span>›</span>
                <span class="text-gray-900 font-medium truncate max-w-[200px]">{{ $post->title }}</span>
            </nav>
        </div>
    </div>

    {{-- Article Content --}}
    <article class="py-12 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Excerpt --}}
            @if ($post->excerpt)
                <p class="text-xl text-gray-600 leading-relaxed mb-8 font-medium italic border-l-4 border-emerald-500 pl-6">
                    {{ $post->excerpt }}
                </p>
            @endif

            {{-- Cover Image --}}
            @if ($post->cover_image)
                <div class="mb-8 rounded-2xl overflow-hidden">
                    <img src="{{ $post->cover_image }}" alt="{{ $post->title }}" class="w-full h-auto">
                </div>
            @endif

            {{-- Body --}}
            <div class="prose prose-lg prose-emerald max-w-none">
                {!! $post->body !!}
            </div>

            {{-- Share --}}
            <div class="mt-12 pt-8 border-t border-gray-200">
                <p class="text-gray-500 text-sm">Bagikan:</p>
                <div class="flex gap-3 mt-2">
                    <a href="https://wa.me/?text={{ urlencode($post->title . ' - ' . url($post->url)) }}" target="_blank"
                        class="inline-flex items-center gap-2 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors text-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                        WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </article>

    {{-- Related Posts --}}
    @if ($relatedPosts->count() > 0)
        <section class="py-12 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Baca Juga</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedPosts as $related)
                        <article
                            class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-shadow border border-gray-100 overflow-hidden group">
                            <div
                                class="h-40 bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center">
                                @if ($related->cover_image)
                                    <img src="{{ $related->cover_image }}" alt="{{ $related->title }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z">
                                        </path>
                                    </svg>
                                @endif
                            </div>
                            <div class="p-5">
                                <p class="text-sm text-gray-500 mb-2">{{ $related->published_at->format('d M Y') }}</p>
                                <h3
                                    class="font-bold text-gray-900 group-hover:text-emerald-600 transition-colors line-clamp-2">
                                    <a href="{{ $related->url }}">{{ $related->title }}</a>
                                </h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
