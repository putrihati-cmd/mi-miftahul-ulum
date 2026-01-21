@extends('admin.layouts.app')

@section('title', 'Edit: ' . $page->title)
@section('header', 'Edit Halaman')

@section('content')
    <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="max-w-4xl">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="mb-6">
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Judul Halaman</label>
                <input type="text" name="title" id="title" value="{{ old('title', $page->title) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                    required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="body" class="block text-sm font-semibold text-gray-700 mb-2">Isi Halaman</label>
                <textarea name="body" id="body" rows="20"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-mono text-sm"
                    required>{{ old('body', $page->body) }}</textarea>
                <p class="text-gray-400 text-sm mt-1">Anda bisa menggunakan tag HTML seperti &lt;h2&gt;, &lt;h3&gt;,
                    &lt;p&gt;, &lt;ul&gt;, &lt;strong&gt;, dll.</p>
                @error('body')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Info --}}
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-600">
                    <strong>URL:</strong>
                    <a href="{{ url($page->slug) }}" target="_blank" class="text-emerald-600 hover:underline">
                        {{ url($page->slug) }}
                    </a>
                </p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                class="inline-flex items-center gap-2 bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.pages.index') }}" class="text-gray-500 hover:text-gray-700">
                Batal
            </a>
        </div>
    </form>
@endsection
