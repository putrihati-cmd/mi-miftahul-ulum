@extends('admin.layouts.app')

@section('title', 'Struktur Kurikulum')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Struktur Kurikulum</h1>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
    @endif

    {{-- Add Form --}}
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="font-semibold text-gray-900 mb-4">Tambah Mata Pelajaran</h2>
        <form action="{{ route('admin.curriculum.structure.store') }}" method="POST" class="grid md:grid-cols-5 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Mata Pelajaran</label>
                <input type="text" name="subject" required
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Kelas</label>
                <select name="grade" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    @for ($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}">Kelas {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Jenis</label>
                <select name="type" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    <option value="wajib">Wajib</option>
                    <option value="muatan_lokal">Muatan Lokal</option>
                    <option value="kepesantrenan">Kepesantrenan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Jam/Minggu</label>
                <input type="number" name="hours_per_week" min="1" max="12" required
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="flex items-end">
                <button type="submit"
                    class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700 text-sm">Tambah</button>
            </div>
        </form>
    </div>

    {{-- List by Grade --}}
    @foreach ($structures as $grade => $subjects)
        <div class="bg-white rounded-lg shadow mb-6 overflow-hidden">
            <div class="bg-emerald-600 px-6 py-3 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Kelas {{ $grade }}</h3>
                <span class="text-emerald-100 text-sm">{{ $subjects->sum('hours_per_week') }} jam/minggu</span>
            </div>
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-2 text-left text-xs font-medium text-gray-500 uppercase">Mata Pelajaran</th>
                        <th class="px-6 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                        <th class="px-6 py-2 text-center text-xs font-medium text-gray-500 uppercase">Jam/Minggu</th>
                        <th class="px-6 py-2 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($subjects as $subject)
                        <tr>
                            <td class="px-6 py-3 text-sm text-gray-900">{{ $subject->subject }}</td>
                            <td class="px-6 py-3">
                                <span
                                    class="px-2 py-1 text-xs rounded-full 
                        {{ $subject->type == 'wajib' ? 'bg-blue-100 text-blue-800' : ($subject->type == 'muatan_lokal' ? 'bg-purple-100 text-purple-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ $subject->type_label }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-center text-sm text-gray-900 font-medium">
                                {{ $subject->hours_per_week }}</td>
                            <td class="px-6 py-3 text-center">
                                <form action="{{ route('admin.curriculum.structure.destroy', $subject) }}" method="POST"
                                    class="inline" onsubmit="return confirm('Hapus?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    @if ($structures->isEmpty())
        <div class="bg-white rounded-lg shadow p-12 text-center text-gray-500">
            Belum ada data struktur kurikulum
        </div>
    @endif
@endsection
