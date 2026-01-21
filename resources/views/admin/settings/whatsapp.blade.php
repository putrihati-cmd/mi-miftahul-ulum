@extends('admin.layouts.app')

@section('title', 'Pengaturan WhatsApp')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">📱 Pengaturan WhatsApp</h1>
            <p class="text-gray-600">Konfigurasi nomor dan pesan WhatsApp untuk website</p>
        </div>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border p-6">
            <form action="{{ route('admin.settings.whatsapp.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="whatsapp_phone" class="block text-sm font-medium text-gray-700 mb-1">
                        Nomor WhatsApp *
                    </label>
                    <div class="flex">
                        <span
                            class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                            +
                        </span>
                        <input type="text" name="whatsapp_phone" id="whatsapp_phone"
                            value="{{ old('whatsapp_phone', $settings['whatsapp_phone']) }}" required
                            placeholder="6281234567890"
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <p class="text-sm text-gray-500 mt-1">Format: kode negara + nomor (tanpa 0 di depan). Contoh:
                        6281234567890</p>
                    @error('whatsapp_phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="whatsapp_message" class="block text-sm font-medium text-gray-700 mb-1">
                        Pesan Default *
                    </label>
                    <textarea name="whatsapp_message" id="whatsapp_message" rows="3" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('whatsapp_message', $settings['whatsapp_message']) }}</textarea>
                    <p class="text-sm text-gray-500 mt-1">Pesan yang muncul saat pengunjung klik tombol WhatsApp</p>
                    @error('whatsapp_message')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="whatsapp_ppdb_message" class="block text-sm font-medium text-gray-700 mb-1">
                        Pesan PPDB *
                    </label>
                    <textarea name="whatsapp_ppdb_message" id="whatsapp_ppdb_message" rows="3" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('whatsapp_ppdb_message', $settings['whatsapp_ppdb_message']) }}</textarea>
                    <p class="text-sm text-gray-500 mt-1">Pesan khusus untuk pertanyaan PPDB</p>
                    @error('whatsapp_ppdb_message')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="whatsapp_enabled" id="whatsapp_enabled" value="1"
                        {{ old('whatsapp_enabled', $settings['whatsapp_enabled']) ? 'checked' : '' }}
                        class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                    <label for="whatsapp_enabled" class="ml-2 text-sm text-gray-700">
                        Tampilkan tombol WhatsApp di website
                    </label>
                </div>

                <div class="pt-4 border-t">
                    <button type="submit"
                        class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                        💾 Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>

        {{-- Preview --}}
        <div class="mt-6 bg-white rounded-xl shadow-sm border p-6">
            <h2 class="font-semibold text-gray-800 mb-4">Preview Tombol WhatsApp</h2>
            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-full flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Tombol ini akan muncul di pojok kanan bawah website</p>
                    <p class="text-sm text-gray-500">Klik untuk menghubungi via WhatsApp</p>
                </div>
            </div>
        </div>
    </div>
@endsection
