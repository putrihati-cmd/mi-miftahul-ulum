@extends('admin.layouts.app')

@section('title', 'Edit Ekstrakurikuler')

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Ekstrakurikuler</h1>

        <form action="{{ route('admin.extracurriculars.update', $extracurricular) }}" method="POST"
            enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ekstrakurikuler *</label>
                <input type="text" name="name" value="{{ old('name', $extracurricular->name) }}" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jadwal</label>
                    <input type="text" name="schedule" value="{{ old('schedule', $extracurricular->schedule) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pelatih/Pembina</label>
                    <input type="text" name="coach" value="{{ old('coach', $extracurricular->coach) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('description', $extracurricular->description) }}</textarea>
            </div>

            <div class="flex gap-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1"
                        {{ old('is_active', $extracurricular->is_active) ? 'checked' : '' }}
                        class="rounded text-emerald-600">
                    <span class="text-sm text-gray-700">Aktif</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_featured" value="1"
                        {{ old('is_featured', $extracurricular->is_featured) ? 'checked' : '' }}
                        class="rounded text-emerald-600">
                    <span class="text-sm text-gray-700">Unggulan</span>
                </label>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                @if ($extracurricular->image)
                    <img src="{{ asset('storage/' . $extracurricular->image) }}"
                        class="w-32 h-32 rounded-lg object-cover mb-2">
                @endif
                <input type="file" name="image" accept="image/*"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit"
                    class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Update</button>
                <a href="{{ route('admin.extracurriculars.index') }}"
                    class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">Batal</a>
            </div>
        </form>
    </div>
@endsection
