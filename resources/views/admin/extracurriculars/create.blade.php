@extends('admin.layouts.app')

@section('title', 'Tambah Ekstrakurikuler')

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Tambah Ekstrakurikuler</h1>

        <form action="{{ route('admin.extracurriculars.store') }}" method="POST" enctype="multipart/form-data"
            class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ekstrakurikuler *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jadwal</label>
                    <input type="text" name="schedule" value="{{ old('schedule') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500"
                        placeholder="contoh: Senin & Kamis, 14:00-16:00">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pelatih/Pembina</label>
                    <input type="text" name="coach" value="{{ old('coach') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                <input type="file" name="image" accept="image/*"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit"
                    class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Simpan</button>
                <a href="{{ route('admin.extracurriculars.index') }}"
                    class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">Batal</a>
            </div>
        </form>
    </div>
@endsection
