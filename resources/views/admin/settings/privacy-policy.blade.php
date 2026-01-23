@extends('admin.layouts.app')

@section('title', 'Kebijakan Privasi')
@section('header', 'Kebijakan Privasi & Syarat Ketentuan')

@section('content')
    <div class="max-w-4xl">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Kebijakan Privasi & Syarat Ketentuan</h2>
                <p class="text-sm text-gray-500 mt-1">Atur konten halaman legal yang ditampilkan di website.</p>
            </div>

            <form action="{{ route('admin.settings.privacy-policy.update') }}" method="POST" class="p-6 space-y-8">
                @csrf
                @method('PUT')

                <!-- Privacy Policy -->
                <div>
                    <label for="privacy_policy" class="block text-sm font-medium text-gray-700 mb-2">
                        Kebijakan Privasi
                    </label>
                    <p class="text-xs text-gray-500 mb-3">Gunakan HTML untuk formatting (h2, h3, p, ul, li)</p>
                    <textarea name="privacy_policy" id="privacy_policy" rows="12"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-mono text-sm">{{ old('privacy_policy', $settings['privacy_policy']) }}</textarea>
                    @error('privacy_policy')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Terms of Service -->
                <div>
                    <label for="terms_of_service" class="block text-sm font-medium text-gray-700 mb-2">
                        Syarat dan Ketentuan
                    </label>
                    <p class="text-xs text-gray-500 mb-3">Gunakan HTML untuk formatting (h2, h3, p, ul, li)</p>
                    <textarea name="terms_of_service" id="terms_of_service" rows="12"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-mono text-sm">{{ old('terms_of_service', $settings['terms_of_service']) }}</textarea>
                    @error('terms_of_service')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                    <div class="text-sm text-gray-500">
                        <a href="{{ route('privacy-policy') }}" target="_blank"
                            class="text-emerald-600 hover:underline">Lihat halaman publik →</a>
                    </div>
                    <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-semibold rounded-xl hover:from-emerald-700 hover:to-teal-700 transition">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
