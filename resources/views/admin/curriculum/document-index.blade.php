@extends('admin.layouts.app')

@section('title', 'Dokumen Kurikulum')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Dokumen Kurikulum</h1>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
    @endif

    {{-- Add Form --}}
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="font-semibold text-gray-900 mb-4">Tambah Dokumen</h2>
        <form action="{{ route('admin.curriculum.documents.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-4">
            @csrf
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Judul Dokumen</label>
                    <input type="text" name="title" required
                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Jenis</label>
                    <select name="type" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                        <option value="kosp">KOSP</option>
                        <option value="atp">ATP</option>
                        <option value="prota">Program Tahunan</option>
                        <option value="promes">Program Semester</option>
                        <option value="silabus">Silabus</option>
                        <option value="modul_ajar">Modul Ajar</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Deskripsi</label>
                <textarea name="description" rows="2" class="w-full border border-gray-300 rounded px-3 py-2 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">File PDF (opsional)</label>
                <input type="file" name="file" accept=".pdf"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700 text-sm">Tambah
                Dokumen</button>
        </form>
    </div>

    {{-- List --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dokumen</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($documents as $doc)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $doc->title }}</div>
                            @if ($doc->description)
                                <div class="text-xs text-gray-500">{{ Str::limit($doc->description, 50) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="px-2 py-1 text-xs rounded-full bg-emerald-100 text-emerald-800">{{ $doc->type_label }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $doc->is_published ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $doc->is_published ? 'Publik' : 'Draft' }}
                            </span>
                            @if ($doc->file)
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800 ml-1">PDF</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('kurikulum.document', $doc->slug) }}" target="_blank"
                                class="text-blue-600 hover:underline text-sm mr-3">Lihat</a>
                            <form action="{{ route('admin.curriculum.documents.destroy', $doc) }}" method="POST"
                                class="inline" onsubmit="return confirm('Hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada dokumen</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $documents->links() }}</div>
@endsection
