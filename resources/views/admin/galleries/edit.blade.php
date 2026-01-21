@extends('admin.layouts.app')

@section('title', 'Edit Album')

@section('content')
    <div class="max-w-3xl">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Album Galeri</h1>

        <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data"
            class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Album *</label>
                <input type="text" name="title" value="{{ old('title', $gallery->title) }}" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('description', $gallery->description) }}</textarea>
            </div>

            <div>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_published" value="1"
                        {{ old('is_published', $gallery->is_published) ? 'checked' : '' }} class="rounded text-emerald-600">
                    <span class="text-sm text-gray-700">Publikasikan</span>
                </label>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cover Album</label>
                @if ($gallery->cover)
                    <img src="{{ asset('storage/' . $gallery->cover) }}" class="w-32 h-32 rounded-lg object-cover mb-2">
                @endif
                <input type="file" name="cover" accept="image/*"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tambah Foto Baru</label>
                <input type="file" name="images[]" accept="image/*" multiple
                    class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>

            @if ($gallery->images->count() > 0)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Saat Ini</label>
                    <div class="grid grid-cols-4 gap-3">
                        @foreach ($gallery->images as $image)
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $image->image) }}"
                                    class="w-full h-24 object-cover rounded-lg">
                                <form action="{{ route('admin.galleries.image.delete', $image) }}" method="POST"
                                    class="absolute top-1 right-1">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="w-6 h-6 bg-red-500 text-white rounded-full text-xs hover:bg-red-600"
                                        onclick="return confirm('Hapus foto ini?')">×</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="flex gap-3 pt-4">
                <button type="submit"
                    class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Update</button>
                <a href="{{ route('admin.galleries.index') }}"
                    class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">Batal</a>
            </div>
        </form>
    </div>
@endsection
