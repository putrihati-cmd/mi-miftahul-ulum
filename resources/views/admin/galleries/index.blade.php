@extends('admin.layouts.app')

@section('title', 'Kelola Galeri')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Galeri</h1>
        <a href="{{ route('admin.galleries.create') }}"
            class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700">
            + Tambah Album
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
    @endif

    <div class="grid md:grid-cols-3 gap-6">
        @forelse($galleries as $gallery)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                @if ($gallery->cover)
                    <img src="{{ asset('storage/' . $gallery->cover) }}" class="w-full h-40 object-cover">
                @else
                    <div class="w-full h-40 bg-gray-200 flex items-center justify-center text-gray-400">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                @endif
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900">{{ $gallery->title }}</h3>
                    <p class="text-sm text-gray-500">{{ $gallery->images_count }} foto</p>
                    <div class="flex gap-2 mt-3">
                        <a href="{{ route('admin.galleries.edit', $gallery) }}"
                            class="text-blue-600 text-sm hover:underline">Edit</a>
                        <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="inline"
                            onsubmit="return confirm('Yakin hapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 text-sm hover:underline">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 text-gray-500">Belum ada album galeri</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $galleries->links() }}</div>
@endsection
