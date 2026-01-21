{{-- WhatsApp Floating Button Component --}}
@php
    use App\Models\Setting;
    $whatsappPhone = Setting::get('whatsapp_phone', config('whatsapp.business_phone', '6281234567890'));
    $defaultMessage = Setting::get(
        'whatsapp_message',
        "Assalamu'alaikum, saya ingin bertanya tentang MI Miftahul Ulum Tegalsari.",
    );
    $whatsappEnabled = Setting::get('whatsapp_enabled', true);
@endphp

@if ($whatsappEnabled)
    <div x-data="{ open: false }" class="fixed z-[9999]" style="bottom: 24px; right: 24px;">
        {{-- Quick Contact Popup --}}
        <div x-show="open" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4" @click.away="open = false"
            class="absolute bottom-20 right-0 w-72 bg-white rounded-2xl shadow-2xl border overflow-hidden mb-2">

            {{-- Header --}}
            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white p-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                    </div>
                    <div>
                        <div class="font-bold">MI Miftahul Ulum</div>
                        <div class="text-sm text-emerald-100">Biasanya membalas dalam 1 jam</div>
                    </div>
                </div>
            </div>

            {{-- Quick Topics --}}
            <div class="p-4 space-y-2">
                <p class="text-sm text-gray-600 mb-3">Pilih topik atau tulis pesan Anda:</p>

                <a href="https://wa.me/{{ $whatsappPhone }}?text={{ urlencode('Assalamu\'alaikum, saya ingin bertanya tentang informasi PPDB MI Miftahul Ulum.') }}"
                    target="_blank"
                    class="flex items-center gap-3 p-3 rounded-xl bg-emerald-50 hover:bg-emerald-100 transition group">
                    <span class="text-2xl">📝</span>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-emerald-700">Pendaftaran PPDB</span>
                </a>

                <a href="https://wa.me/{{ $whatsappPhone }}?text={{ urlencode('Assalamu\'alaikum, saya ingin menanyakan jadwal kegiatan di MI Miftahul Ulum.') }}"
                    target="_blank"
                    class="flex items-center gap-3 p-3 rounded-xl bg-blue-50 hover:bg-blue-100 transition group">
                    <span class="text-2xl">📅</span>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-blue-700">Jadwal Kegiatan</span>
                </a>

                <a href="https://wa.me/{{ $whatsappPhone }}?text={{ urlencode('Assalamu\'alaikum, saya ingin bertanya tentang biaya pendidikan di MI Miftahul Ulum.') }}"
                    target="_blank"
                    class="flex items-center gap-3 p-3 rounded-xl bg-amber-50 hover:bg-amber-100 transition group">
                    <span class="text-2xl">💰</span>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-amber-700">Biaya Pendidikan</span>
                </a>

                <a href="https://wa.me/{{ $whatsappPhone }}?text={{ urlencode($defaultMessage) }}" target="_blank"
                    class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 hover:bg-gray-100 transition group">
                    <span class="text-2xl">💬</span>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Pertanyaan Lainnya</span>
                </a>
            </div>

            {{-- Footer --}}
            <div class="px-4 pb-4">
                <a href="https://wa.me/{{ $whatsappPhone }}?text={{ urlencode($defaultMessage) }}" target="_blank"
                    class="flex items-center justify-center gap-2 w-full py-3 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-xl font-medium hover:from-emerald-700 hover:to-teal-700 transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                    </svg>
                    Chat Sekarang
                </a>
            </div>
        </div>

        {{-- Floating Button --}}
        <button @click="open = !open"
            class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center group hover:scale-110"
            :class="{ 'rotate-90': open }">
            <svg x-show="!open" class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path
                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
            </svg>
            <svg x-show="open" class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Pulse Animation --}}
        <div class="absolute -inset-1 bg-emerald-400 rounded-full animate-ping opacity-25 pointer-events-none"></div>
    </div>
@endif
