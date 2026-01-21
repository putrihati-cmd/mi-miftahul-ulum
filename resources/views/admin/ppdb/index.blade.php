@extends('admin.layouts.app')

@section('title', 'Pendaftaran PPDB')
@section('header', 'Pendaftaran PPDB')

@section('content')
    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <a href="{{ route('admin.ppdb.index') }}"
            class="bg-white rounded-xl p-4 border {{ !$status ? 'border-emerald-500 ring-1 ring-emerald-500' : 'border-gray-100' }} hover:shadow-md transition-shadow">
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
            <p class="text-gray-500 text-sm">Total</p>
        </a>
        <a href="{{ route('admin.ppdb.index', ['status' => 'baru']) }}"
            class="bg-white rounded-xl p-4 border {{ $status === 'baru' ? 'border-blue-500 ring-1 ring-blue-500' : 'border-gray-100' }} hover:shadow-md transition-shadow">
            <p class="text-2xl font-bold text-blue-600">{{ $stats['baru'] }}</p>
            <p class="text-gray-500 text-sm">Baru</p>
        </a>
        <a href="{{ route('admin.ppdb.index', ['status' => 'diproses']) }}"
            class="bg-white rounded-xl p-4 border {{ $status === 'diproses' ? 'border-yellow-500 ring-1 ring-yellow-500' : 'border-gray-100' }} hover:shadow-md transition-shadow">
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['diproses'] }}</p>
            <p class="text-gray-500 text-sm">Diproses</p>
        </a>
        <a href="{{ route('admin.ppdb.index', ['status' => 'diterima']) }}"
            class="bg-white rounded-xl p-4 border {{ $status === 'diterima' ? 'border-green-500 ring-1 ring-green-500' : 'border-gray-100' }} hover:shadow-md transition-shadow">
            <p class="text-2xl font-bold text-green-600">{{ $stats['diterima'] }}</p>
            <p class="text-gray-500 text-sm">Diterima</p>
        </a>
        <a href="{{ route('admin.ppdb.index', ['status' => 'ditolak']) }}"
            class="bg-white rounded-xl p-4 border {{ $status === 'ditolak' ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-100' }} hover:shadow-md transition-shadow">
            <p class="text-2xl font-bold text-red-600">{{ $stats['ditolak'] }}</p>
            <p class="text-gray-500 text-sm">Ditolak</p>
        </a>
    </div>

    {{-- Actions Bar --}}
    <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center mb-6">
        {{-- Search --}}
        <form action="{{ route('admin.ppdb.index') }}" method="GET" class="flex gap-2 w-full sm:w-auto">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, orang tua, atau WA..."
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 w-full sm:w-64">
            <button type="submit" class="bg-gray-100 px-4 py-2 rounded-lg hover:bg-gray-200">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </button>
        </form>

        {{-- Export Button --}}
        <a href="{{ route('admin.ppdb.export', ['status' => $status]) }}"
            class="inline-flex items-center gap-2 bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
            </svg>
            Export CSV
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-4 text-sm font-semibold text-gray-900">Nama Anak</th>
                        <th class="text-left px-6 py-4 text-sm font-semibold text-gray-900">Orang Tua</th>
                        <th class="text-left px-6 py-4 text-sm font-semibold text-gray-900">No. WA</th>
                        <th class="text-left px-6 py-4 text-sm font-semibold text-gray-900">Status</th>
                        <th class="text-left px-6 py-4 text-sm font-semibold text-gray-900">Tanggal</th>
                        <th class="text-right px-6 py-4 text-sm font-semibold text-gray-900 w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($registrations as $reg)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ $reg->nama_lengkap }}</p>
                                <p class="text-sm text-gray-500">{{ $reg->jenis_kelamin_lengkap }} • {{ $reg->usia }}
                                    tahun</p>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $reg->nama_orang_tua }}</td>
                            <td class="px-6 py-4">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $reg->nomor_wa) }}" target="_blank"
                                    class="text-green-600 hover:text-green-700 font-medium">
                                    {{ $reg->nomor_wa }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.ppdb.updateStatus', $reg) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()"
                                        class="text-sm border border-gray-300 rounded-lg px-2 py-1 focus:ring-1 focus:ring-emerald-500
                                                   @if ($reg->status === 'baru') bg-blue-50 text-blue-700
                                                   @elseif($reg->status === 'diproses') bg-yellow-50 text-yellow-700
                                                   @elseif($reg->status === 'diterima') bg-green-50 text-green-700
                                                   @elseif($reg->status === 'ditolak') bg-red-50 text-red-700 @endif">
                                        <option value="baru" {{ $reg->status === 'baru' ? 'selected' : '' }}>Baru
                                        </option>
                                        <option value="diproses" {{ $reg->status === 'diproses' ? 'selected' : '' }}>
                                            Diproses</option>
                                        <option value="diterima" {{ $reg->status === 'diterima' ? 'selected' : '' }}>
                                            Diterima</option>
                                        <option value="ditolak" {{ $reg->status === 'ditolak' ? 'selected' : '' }}>Ditolak
                                        </option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $reg->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.ppdb.show', $reg) }}"
                                        class="text-emerald-600 hover:text-emerald-700" title="Detail">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.ppdb.destroy', $reg) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-600" title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                @if ($search)
                                    Tidak ada hasil untuk "{{ $search }}"
                                @else
                                    Belum ada pendaftaran.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($registrations->hasPages())
        <div class="mt-6">
            {{ $registrations->appends(['status' => $status, 'search' => $search])->links() }}
        </div>
    @endif
@endsection
