@extends('admin.layouts.app')

@section('title', 'Halaman Statis')
@section('header', 'Halaman Statis')

@section('content')
    <p class="text-gray-500 mb-6">Edit halaman naratif yang tampil di website</p>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-6 py-4 text-sm font-semibold text-gray-900">Judul Halaman</th>
                    <th class="text-left px-6 py-4 text-sm font-semibold text-gray-900">URL</th>
                    <th class="text-right px-6 py-4 text-sm font-semibold text-gray-900 w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pages as $page)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-900">{{ $page->title }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <code class="text-sm bg-gray-100 px-2 py-1 rounded">/{{ $page->slug }}</code>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ $page->url }}" target="_blank" class="text-gray-400 hover:text-gray-600"
                                    title="Lihat">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                        </path>
                                    </svg>
                                </a>
                                <a href="{{ route('admin.pages.edit', $page) }}"
                                    class="text-emerald-600 hover:text-emerald-700" title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-12 text-center text-gray-500">
                            Belum ada halaman statis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
