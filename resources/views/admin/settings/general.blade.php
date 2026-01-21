@extends('admin.layouts.app')

@section('title', 'Pengaturan Umum')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">⚙️ Pengaturan Umum</h1>
            <p class="text-gray-600">Konfigurasi informasi dasar madrasah</p>
        </div>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border p-6">
            <form action="{{ route('admin.settings.general.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="school_name" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Madrasah *
                    </label>
                    <input type="text" name="school_name" id="school_name"
                        value="{{ old('school_name', $settings['school_name']) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    @error('school_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="school_address" class="block text-sm font-medium text-gray-700 mb-1">
                        Alamat Lengkap *
                    </label>
                    <textarea name="school_address" id="school_address" rows="2" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('school_address', $settings['school_address']) }}</textarea>
                    @error('school_address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="school_phone" class="block text-sm font-medium text-gray-700 mb-1">
                            Nomor Telepon *
                        </label>
                        <input type="text" name="school_phone" id="school_phone"
                            value="{{ old('school_phone', $settings['school_phone']) }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        @error('school_phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="school_email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email *
                        </label>
                        <input type="email" name="school_email" id="school_email"
                            value="{{ old('school_email', $settings['school_email']) }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        @error('school_email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="school_description" class="block text-sm font-medium text-gray-700 mb-1">
                        Deskripsi Singkat *
                    </label>
                    <textarea name="school_description" id="school_description" rows="3" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('school_description', $settings['school_description']) }}</textarea>
                    <p class="text-sm text-gray-500 mt-1">Deskripsi ini akan muncul di footer dan meta description</p>
                    @error('school_description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t">
                    <button type="submit"
                        class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                        💾 Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
