@extends('layouts.app')

@section('title', $teacher->name . ' - Guru')

@section('content')
    <div class="py-12 bg-gradient-to-b from-emerald-50 to-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav class="mb-6">
                <ol class="flex items-center gap-2 text-sm text-gray-600">
                    <li><a href="{{ route('home') }}" class="hover:text-emerald-600">Beranda</a></li>
                    <li>/</li>
                    <li><a href="{{ route('guru-staff.index') }}" class="hover:text-emerald-600">Guru & Staff</a></li>
                    <li>/</li>
                    <li class="font-medium text-gray-900">{{ $teacher->name }}</li>
                </ol>
            </nav>

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                {{-- Header --}}
                <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-8">
                    <div class="flex flex-col md:flex-row items-center gap-6">
                        {{-- Photo --}}
                        <div class="flex-shrink-0">
                            @if ($teacher->photo)
                                <img src="{{ $teacher->photo_url }}" alt="{{ $teacher->name }}"
                                    class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg">
                            @else
                                <div
                                    class="w-32 h-32 rounded-full bg-white flex items-center justify-center text-4xl font-bold text-emerald-600 border-4 border-emerald-200">
                                    {{ strtoupper(substr($teacher->name, 0, 2)) }}
                                </div>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="text-center md:text-left">
                            <h1 class="text-3xl font-bold text-white mb-2">{{ $teacher->name }}</h1>
                            <p class="text-emerald-100 text-lg mb-2">{{ $teacher->position }}</p>
                            @if ($teacher->nip)
                                <p class="text-emerald-200 text-sm">NIP: {{ $teacher->nip }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Content --}}
                <div class="p-6">
                    {{-- Details Grid --}}
                    <div class="grid md:grid-cols-2 gap-6 mb-6">
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div
                                    class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-xl flex-shrink-0">
                                    🎓</div>
                                <div>
                                    <div class="text-sm text-gray-500">Pendidikan</div>
                                    <div class="font-semibold text-gray-900">{{ $teacher->education ?? '-' }}</div>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div
                                    class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center text-xl flex-shrink-0">
                                    👤</div>
                                <div>
                                    <div class="text-sm text-gray-500">Jenis Kelamin</div>
                                    <div class="font-semibold text-gray-900">{{ $teacher->gender_label }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            @if ($teacher->email)
                                <div class="flex items-start gap-3">
                                    <div
                                        class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center text-xl flex-shrink-0">
                                        📧</div>
                                    <div>
                                        <div class="text-sm text-gray-500">Email</div>
                                        <div class="font-semibold text-gray-900">{{ $teacher->email }}</div>
                                    </div>
                                </div>
                            @endif

                            @if ($teacher->phone)
                                <div class="flex items-start gap-3">
                                    <div
                                        class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center text-xl flex-shrink-0">
                                        📞</div>
                                    <div>
                                        <div class="text-sm text-gray-500">Telepon</div>
                                        <div class="font-semibold text-gray-900">{{ $teacher->phone }}</div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Bio --}}
                    @if ($teacher->bio)
                        <div class="border-t border-gray-200 pt-6 mb-6">
                            <h3 class="font-bold text-gray-900 mb-3">Profil</h3>
                            <div class="prose max-w-none text-gray-600">
                                {!! nl2br(e($teacher->bio)) !!}
                            </div>
                        </div>
                    @endif

                    {{-- Certifications --}}
                    @if ($teacher->certifications && count($teacher->certifications) > 0)
                        <div class="border-t border-gray-200 pt-6 mb-6">
                            <h3 class="font-bold text-gray-900 mb-3">Sertifikasi & Pelatihan</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($teacher->certifications as $cert)
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-sm rounded-full">
                                        {{ $cert }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Back Link --}}
                    <div class="border-t border-gray-200 pt-6">
                        <a href="{{ route('guru-staff.index') }}"
                            class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali ke Daftar Guru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
