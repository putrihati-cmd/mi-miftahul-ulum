@extends('admin.layouts.app')

@section('title', 'Detail Pendaftaran')
@section('header', 'Detail Pendaftaran')

@section('content')
    <div class="max-w-3xl">
        {{-- Back Button --}}
        <a href="{{ route('admin.ppdb.index') }}"
            class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 mb-6">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar
        </a>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold">{{ $ppdb->nama_lengkap }}</h2>
                        <p class="text-emerald-100">Pendaftaran {{ $ppdb->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if ($ppdb->status === 'baru') bg-blue-100 text-blue-800
                            @elseif($ppdb->status === 'diproses') bg-yellow-100 text-yellow-800
                            @elseif($ppdb->status === 'diterima') bg-green-100 text-green-800
                            @elseif($ppdb->status === 'ditolak') bg-red-100 text-red-800 @endif">
                            {{ $ppdb->status_label }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-6">
                {{-- Data Anak --}}
                <h3 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100">👦 Data Calon Siswa</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                    <div>
                        <dt class="text-sm text-gray-500">Nama Lengkap</dt>
                        <dd class="font-medium text-gray-900">{{ $ppdb->nama_lengkap }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Jenis Kelamin</dt>
                        <dd class="font-medium text-gray-900">{{ $ppdb->jenis_kelamin_lengkap }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Tempat, Tanggal Lahir</dt>
                        <dd class="font-medium text-gray-900">{{ $ppdb->tempat_lahir }},
                            {{ $ppdb->tanggal_lahir->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Usia</dt>
                        <dd class="font-medium text-gray-900">{{ $ppdb->usia }} tahun</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-sm text-gray-500">Alamat</dt>
                        <dd class="font-medium text-gray-900">{{ $ppdb->alamat }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Asal Sekolah/TK</dt>
                        <dd class="font-medium text-gray-900">{{ $ppdb->asal_sekolah ?? '-' }}</dd>
                    </div>
                </dl>

                {{-- Data Orang Tua --}}
                <h3 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100">👨‍👩‍👧 Data Orang Tua/Wali
                </h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                    <div>
                        <dt class="text-sm text-gray-500">Nama Orang Tua/Wali</dt>
                        <dd class="font-medium text-gray-900">{{ $ppdb->nama_orang_tua }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Nomor WhatsApp</dt>
                        <dd class="font-medium">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $ppdb->nomor_wa) }}" target="_blank"
                                class="inline-flex items-center gap-2 text-green-600 hover:text-green-700">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                </svg>
                                {{ $ppdb->nomor_wa }}
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Email</dt>
                        <dd class="font-medium text-gray-900">{{ $ppdb->email ?? '-' }}</dd>
                    </div>
                </dl>

                {{-- Status Update --}}
                <h3 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100">📋 Update Status</h3>
                <form action="{{ route('admin.ppdb.updateStatus', $ppdb) }}" method="POST" class="flex gap-4 items-end">
                    @csrf
                    @method('PATCH')
                    <div class="flex-1">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status
                            Pendaftaran</label>
                        <select name="status" id="status"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="baru" {{ $ppdb->status === 'baru' ? 'selected' : '' }}>Pendaftaran Baru
                            </option>
                            <option value="diproses" {{ $ppdb->status === 'diproses' ? 'selected' : '' }}>Sedang Diproses
                            </option>
                            <option value="diterima" {{ $ppdb->status === 'diterima' ? 'selected' : '' }}>Diterima</option>
                            <option value="ditolak" {{ $ppdb->status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <button type="submit"
                        class="bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-colors">
                        Update Status
                    </button>
                </form>
            </div>
        </div>

        {{-- Delete --}}
        <div class="mt-6 pt-6 border-t border-gray-200">
            <form action="{{ route('admin.ppdb.destroy', $ppdb) }}" method="POST"
                onsubmit="return confirm('Yakin ingin menghapus data pendaftaran ini? Tindakan ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">
                    Hapus Data Pendaftaran
                </button>
            </form>
        </div>
    </div>
@endsection
