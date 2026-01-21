@extends('admin.layouts.app')

@section('title', 'Edit Prestasi')

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Prestasi</h1>

        <form action="{{ route('admin.achievements.update', $achievement) }}" method="POST" enctype="multipart/form-data"
            class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Prestasi *</label>
                <input type="text" name="title" value="{{ old('title', $achievement->title) }}" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kompetisi *</label>
                <input type="text" name="competition" value="{{ old('competition', $achievement->competition) }}"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
                    <select name="category" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="academic"
                            {{ old('category', $achievement->category) == 'academic' ? 'selected' : '' }}>Akademik</option>
                        <option value="non_academic"
                            {{ old('category', $achievement->category) == 'non_academic' ? 'selected' : '' }}>Non-Akademik
                        </option>
                        <option value="school" {{ old('category', $achievement->category) == 'school' ? 'selected' : '' }}>
                            Kelembagaan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tingkat *</label>
                    <select name="level" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                        @foreach (['school' => 'Sekolah', 'district' => 'Kecamatan', 'city' => 'Kabupaten/Kota', 'province' => 'Provinsi', 'national' => 'Nasional', 'international' => 'Internasional'] as $val => $label)
                            <option value="{{ $val }}"
                                {{ old('level', $achievement->level) == $val ? 'selected' : '' }}>{{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Peringkat *</label>
                    <select name="rank" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                        @foreach (['juara_1' => 'Juara 1', 'juara_2' => 'Juara 2', 'juara_3' => 'Juara 3', 'harapan' => 'Harapan', 'finalis' => 'Finalis', 'peserta' => 'Peserta'] as $val => $label)
                            <option value="{{ $val }}"
                                {{ old('rank', $achievement->rank) == $val ? 'selected' : '' }}>{{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Peserta/Tim *</label>
                    <input type="text" name="participant" value="{{ old('participant', $achievement->participant) }}"
                        required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal *</label>
                    <input type="date" name="achieved_at"
                        value="{{ old('achieved_at', $achievement->achieved_at?->format('Y-m-d')) }}" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Penyelenggara</label>
                <input type="text" name="organizer" value="{{ old('organizer', $achievement->organizer) }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('description', $achievement->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto/Sertifikat</label>
                @if ($achievement->image)
                    <img src="{{ asset('storage/' . $achievement->image) }}"
                        class="w-32 h-32 rounded-lg object-cover mb-2">
                @endif
                <input type="file" name="image" accept="image/*"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit"
                    class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Update</button>
                <a href="{{ route('admin.achievements.index') }}"
                    class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">Batal</a>
            </div>
        </form>
    </div>
@endsection
