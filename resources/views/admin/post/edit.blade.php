@extends('admin.layouts.app')

@section('title', 'Edit: ' . $post->title)
@section('header', 'Edit ' . $post->type_label)

@section('content')
    <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="max-w-4xl">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="mb-6">
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Judul</label>
                <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                    placeholder="Tulis judul yang menarik..." required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Cover Image Upload --}}
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Gambar Cover
                    <span class="font-normal text-gray-400">(opsional)</span>
                </label>

                <div class="flex items-start gap-4">
                    {{-- Current/Preview Image --}}
                    <div id="preview-container" class="{{ $post->cover_image ? '' : 'hidden' }} w-40 flex-shrink-0">
                        <div class="relative rounded-lg overflow-hidden bg-gray-100">
                            <img id="preview-image" src="{{ $post->cover_image ?? '' }}" alt="Cover"
                                class="w-full h-24 object-cover">
                            @if ($post->cover_image)
                                <button type="button" onclick="removeCover()"
                                    class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 hover:bg-red-600"
                                    title="Hapus gambar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            @endif
                        </div>
                        <p id="current-label" class="text-xs text-gray-500 mt-1 {{ $post->cover_image ? '' : 'hidden' }}">
                            Gambar saat ini</p>
                    </div>

                    <div class="flex-1">
                        <input type="file" name="cover_image" id="cover_image" accept="image/jpeg,image/png,image/webp"
                            onchange="previewFile(this)"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                        <p class="text-gray-400 text-sm mt-1">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
                        <p class="text-gray-400 text-sm">Upload gambar baru untuk mengganti yang lama.</p>
                    </div>
                </div>

                <input type="hidden" name="remove_cover" id="remove_cover" value="0">

                @error('cover_image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="excerpt" class="block text-sm font-semibold text-gray-700 mb-2">
                    Ringkasan
                    <span class="font-normal text-gray-400">(opsional)</span>
                </label>
                <textarea name="excerpt" id="excerpt" rows="2"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                    placeholder="Ringkasan singkat yang akan tampil di preview...">{{ old('excerpt', $post->excerpt) }}</textarea>
                <p class="text-gray-400 text-sm mt-1">Maksimal 500 karakter.</p>
                @error('excerpt')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="body" class="block text-sm font-semibold text-gray-700 mb-2">Isi Konten</label>
                <textarea name="body" id="body" rows="15"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-mono text-sm"
                    placeholder="Tulis konten di sini..." required>{{ old('body', $post->body) }}</textarea>
                <p class="text-gray-400 text-sm mt-1">Anda bisa menggunakan tag HTML.</p>
                @error('body')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 mb-6">
                <input type="checkbox" name="is_featured" id="is_featured" value="1"
                    {{ old('is_featured', $post->is_featured) ? 'checked' : '' }}
                    class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                <label for="is_featured" class="text-sm text-gray-700">
                    <span class="font-semibold">Tampilkan di Homepage</span>
                    <span class="text-gray-400">(featured)</span>
                </label>
            </div>

            {{-- Status Info --}}
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-600">
                    <strong>Status:</strong>
                    @if ($post->is_published)
                        <span class="text-green-600">Dipublikasikan {{ $post->published_at->format('d M Y, H:i') }}</span>
                    @else
                        <span class="text-gray-500">Draft</span>
                    @endif
                </p>
                <p class="text-sm text-gray-600 mt-1">
                    <strong>Slug:</strong> {{ $post->slug }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            @if ($post->is_published)
                <button type="submit" name="action" value="publish"
                    class="inline-flex items-center gap-2 bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan Perubahan
                </button>
                <button type="submit" name="action" value="unpublish"
                    class="inline-flex items-center gap-2 bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-colors">
                    Jadikan Draft
                </button>
            @else
                <button type="submit" name="action" value="publish"
                    class="inline-flex items-center gap-2 bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Publikasikan
                </button>
                <button type="submit" name="action" value="draft"
                    class="inline-flex items-center gap-2 bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-colors">
                    Simpan Draft
                </button>
            @endif
            <a href="{{ route('admin.posts.index', ['type' => $post->type]) }}"
                class="text-gray-500 hover:text-gray-700">
                Batal
            </a>
        </div>
    </form>

    <script>
        function previewFile(input) {
            const preview = document.getElementById('preview-image');
            const container = document.getElementById('preview-container');
            const currentLabel = document.getElementById('current-label');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.classList.remove('hidden');
                    if (currentLabel) currentLabel.textContent = 'Gambar baru';
                };
                reader.readAsDataURL(input.files[0]);

                // Reset remove flag
                document.getElementById('remove_cover').value = '0';
            }
        }

        function removeCover() {
            if (confirm('Yakin ingin menghapus gambar cover?')) {
                document.getElementById('remove_cover').value = '1';
                document.getElementById('preview-container').classList.add('hidden');
                document.getElementById('cover_image').value = '';
            }
        }
    </script>
@endsection
