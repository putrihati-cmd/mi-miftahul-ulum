@extends('admin.layouts.app')

@section('title', 'Kelola Fasilitas')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">🏫 Kelola Fasilitas</h1>
                <p class="text-gray-600">Manajemen fasilitas & sarana prasarana</p>
            </div>
            <a href="{{ route('admin.facilities.create') }}"
                class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Fasilitas
            </a>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl shadow-sm border">
                <div class="text-3xl font-bold text-emerald-600">{{ $stats['total'] }}</div>
                <div class="text-sm text-gray-600">Total Fasilitas</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border">
                <div class="text-3xl font-bold text-blue-600">{{ $stats['available'] }}</div>
                <div class="text-sm text-gray-600">Tersedia</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border">
                <div class="text-3xl font-bold text-green-600">{{ $stats['baik'] }}</div>
                <div class="text-sm text-gray-600">Kondisi Baik</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border">
                <div class="text-3xl font-bold text-yellow-600">{{ $stats['perlu_perbaikan'] }}</div>
                <div class="text-sm text-gray-600">Perlu Perbaikan</div>
            </div>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Kondisi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($facilities as $facility)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        @if ($facility->photo)
                                            <img src="{{ $facility->photo_url }}" alt="{{ $facility->name }}"
                                                class="w-10 h-10 rounded-lg object-cover mr-3">
                                        @else
                                            <div
                                                class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center mr-3">
                                                <span class="text-lg">🏛️</span>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $facility->name }}</div>
                                            <div class="text-sm text-gray-500 truncate max-w-xs">
                                                {{ Str::limit($facility->description, 50) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">
                                        {{ $facility->type_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $facility->quantity }} unit
                                    @if ($facility->capacity)
                                        <span class="text-gray-400">({{ $facility->capacity }} orang)</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2 py-1 text-xs rounded-full
                                    @if ($facility->condition == 'baik') bg-green-100 text-green-700
                                    @elseif($facility->condition == 'rusak_ringan') bg-yellow-100 text-yellow-700
                                    @else bg-red-100 text-red-700 @endif">
                                        {{ $facility->condition_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($facility->is_available)
                                        <span class="w-3 h-3 inline-block rounded-full bg-green-500"
                                            title="Tersedia"></span>
                                    @else
                                        <span class="w-3 h-3 inline-block rounded-full bg-red-500"
                                            title="Tidak Tersedia"></span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('admin.facilities.edit', $facility) }}"
                                        class="text-emerald-600 hover:text-emerald-800">Edit</a>
                                    <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST"
                                        class="inline" onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <div class="text-4xl mb-2">🏫</div>
                                    <p>Belum ada data fasilitas</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($facilities->hasPages())
                <div class="px-6 py-4 border-t">
                    {{ $facilities->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
