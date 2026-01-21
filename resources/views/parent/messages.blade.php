@extends('layouts.app')

@section('title', 'Komunikasi Guru')

@section('content')
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">💬 Komunikasi Guru</h1>
                <p class="text-gray-600 mt-1">Kirim pesan ke wali kelas anak Anda</p>
            </div>

            {{-- Send Message Form --}}
            <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-200">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Kirim Pesan Baru</h2>

                <form action="{{ route('parent.messages.send') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Anak</label>
                            <select name="student_id" id="student_id" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}">{{ $student->name }} - Kelas
                                        {{ $student->grade }}{{ $student->class_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subjek</label>
                            <input type="text" name="subject" id="subject" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-emerald-500 focus:border-emerald-500"
                                placeholder="Contoh: Izin tidak masuk">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
                            <textarea name="message" id="message" rows="4" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-emerald-500 focus:border-emerald-500"
                                placeholder="Tulis pesan Anda..."></textarea>
                        </div>
                        <button type="submit"
                            class="w-full bg-emerald-600 text-white py-3 rounded-lg hover:bg-emerald-700 font-medium">
                            Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Message History --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900">Riwayat Pesan</h2>
                </div>

                <div class="divide-y divide-gray-200">
                    @forelse($messages as $message)
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $message->subject }}</h3>
                                    <p class="text-sm text-gray-500">Untuk: {{ $message->student->name }}</p>
                                </div>
                                <span class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-600 mb-3">{{ $message->message }}</p>

                            @if ($message->reply)
                                <div class="mt-4 p-4 bg-emerald-50 rounded-lg border border-emerald-100">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="text-emerald-600 font-medium">Balasan dari Guru</span>
                                        <span
                                            class="text-xs text-gray-500">{{ $message->replied_at?->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-gray-700">{{ $message->reply }}</p>
                                </div>
                            @else
                                <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">
                                    Menunggu balasan
                                </span>
                            @endif
                        </div>
                    @empty
                        <div class="p-8 text-center text-gray-500">
                            Belum ada riwayat pesan.
                        </div>
                    @endforelse
                </div>

                @if ($messages->hasPages())
                    <div class="p-6 border-t border-gray-200">
                        {{ $messages->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
