@extends('admin.layouts.app')

@section('title', 'Kelola Ekstrakurikuler')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Ekstrakurikuler</h1>
        <a href="{{ route('admin.extracurriculars.create') }}"
            class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700">
            + Tambah Ekskul
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jadwal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelatih</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($extracurriculars as $ekskul)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if ($ekskul->image)
                                    <img src="{{ asset('storage/' . $ekskul->image) }}"
                                        class="w-10 h-10 rounded-lg object-cover">
                                @endif
                                <div class="font-medium text-gray-900">{{ $ekskul->name }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $ekskul->schedule ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $ekskul->coach ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $ekskul->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $ekskul->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            @if ($ekskul->is_featured)
                                <span
                                    class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 ml-1">Unggulan</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.extracurriculars.edit', $ekskul) }}"
                                class="text-blue-600 hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.extracurriculars.destroy', $ekskul) }}" method="POST"
                                class="inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada data ekstrakurikuler</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $extracurriculars->links() }}</div>
@endsection
