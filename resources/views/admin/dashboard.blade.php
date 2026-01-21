@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['stories'] }}</p>
                    <p class="text-gray-500 text-sm">Cerita</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['articles'] }}</p>
                    <p class="text-gray-500 text-sm">Artikel</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['announcements'] }}</p>
                    <p class="text-gray-500 text-sm">Pengumuman</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pages'] }}</p>
                    <p class="text-gray-500 text-sm">Halaman</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="font-semibold text-gray-900 mb-4">Status Publikasi</h3>
            <div class="flex gap-4">
                <div class="flex-1 bg-green-50 rounded-lg p-4 text-center">
                    <p class="text-2xl font-bold text-green-600">{{ $stats['published'] }}</p>
                    <p class="text-green-700 text-sm">Dipublikasi</p>
                </div>
                <div class="flex-1 bg-gray-50 rounded-lg p-4 text-center">
                    <p class="text-2xl font-bold text-gray-600">{{ $stats['drafts'] }}</p>
                    <p class="text-gray-700 text-sm">Draft</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
            <div class="flex gap-4">
                <a href="{{ route('admin.posts.create', ['type' => 'story']) }}"
                    class="flex-1 bg-emerald-600 text-white rounded-lg p-4 text-center hover:bg-emerald-700 transition-colors">
                    + Cerita Baru
                </a>
                <a href="{{ route('admin.posts.create', ['type' => 'article']) }}"
                    class="flex-1 bg-blue-600 text-white rounded-lg p-4 text-center hover:bg-blue-700 transition-colors">
                    + Artikel Baru
                </a>
            </div>
        </div>
    </div>

    {{-- Recent Posts --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <h3 class="font-semibold text-gray-900">Konten Terbaru</h3>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($recentPosts as $post)
                <div class="p-6 flex items-center justify-between">
                    <div>
                        <p class="font-medium text-gray-900">{{ $post->title }}</p>
                        <p class="text-sm text-gray-500">
                            {{ $post->type_label }} •
                            @if ($post->is_published)
                                <span class="text-green-600">Dipublikasi {{ $post->published_at->diffForHumans() }}</span>
                            @else
                                <span class="text-gray-400">Draft</span>
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('admin.posts.edit', $post) }}"
                        class="text-emerald-600 hover:text-emerald-700 font-medium text-sm">
                        Edit
                    </a>
                </div>
            @empty
                <div class="p-6 text-center text-gray-500">
                    Belum ada konten. <a href="{{ route('admin.posts.create') }}" class="text-emerald-600">Buat
                        sekarang</a>
                </div>
            @endforelse
        </div>
    </div>
@endsection
