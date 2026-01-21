@extends('admin.layouts.app')

@section('title', 'Edit Fasilitas')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.facilities.index') }}" class="text-emerald-600 hover:text-emerald-800 flex items-center">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h1 class="text-xl font-bold text-gray-800 mb-6">Edit Fasilitas: {{ $facility->name }}</h1>

            <form action="{{ route('admin.facilities.update', $facility) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Fasilitas *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $facility->name) }}" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipe *</label>
                        <select name="type" id="type" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="ruangan" {{ old('type', $facility->type) == 'ruangan' ? 'selected' : '' }}>
                                Ruangan</option>
                            <option value="peralatan" {{ old('type', $facility->type) == 'peralatan' ? 'selected' : '' }}>
                                Peralatan</option>
                            <option value="area" {{ old('type', $facility->type) == 'area' ? 'selected' : '' }}>Area
                                Outdoor</option>
                            <option value="kendaraan" {{ old('type', $facility->type) == 'kendaraan' ? 'selected' : '' }}>
                                Kendaraan</option>
                            <option value="lainnya" {{ old('type', $facility->type) == 'lainnya' ? 'selected' : '' }}>
                                Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label for="condition" class="block text-sm font-medium text-gray-700 mb-1">Kondisi *</label>
                        <select name="condition" id="condition" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="baik"
                                {{ old('condition', $facility->condition) == 'baik' ? 'selected' : '' }}>Baik</option>
                            <option value="rusak_ringan"
                                {{ old('condition', $facility->condition) == 'rusak_ringan' ? 'selected' : '' }}>Rusak
                                Ringan</option>
                            <option value="rusak_berat"
                                {{ old('condition', $facility->condition) == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat
                            </option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('description', $facility->description) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Unit *</label>
                        <input type="number" name="quantity" id="quantity"
                            value="{{ old('quantity', $facility->quantity) }}" min="1" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div>
                        <label for="capacity" class="block text-sm font-medium text-gray-700 mb-1">Kapasitas (orang)</label>
                        <input type="number" name="capacity" id="capacity"
                            value="{{ old('capacity', $facility->capacity) }}" min="0"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                    @if ($facility->photo)
                        <div class="mb-3 flex items-center gap-4">
                            <img src="{{ $facility->photo_url }}" alt="{{ $facility->name }}"
                                class="w-24 h-24 object-cover rounded-lg">
                            <label class="flex items-center text-sm text-red-600">
                                <input type="checkbox" name="remove_photo" value="1" class="mr-2">
                                Hapus foto
                            </label>
                        </div>
                    @endif
                    <input type="file" name="photo" id="photo" accept="image/*"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG, WEBP. Max: 2MB</p>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="is_available" id="is_available" value="1"
                        {{ old('is_available', $facility->is_available) ? 'checked' : '' }}
                        class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                    <label for="is_available" class="ml-2 text-sm text-gray-700">Tersedia untuk digunakan</label>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                        Update Fasilitas
                    </button>
                    <a href="{{ route('admin.facilities.index') }}"
                        class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
