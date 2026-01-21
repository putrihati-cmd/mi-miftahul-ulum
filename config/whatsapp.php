<?php

return [

    /*
    |--------------------------------------------------------------------------
    | WhatsApp Business Phone Number
    |--------------------------------------------------------------------------
    |
    | The WhatsApp Business phone number for the school.
    | Format: country code + number without spaces or dashes
    | Example: 6281234567890 (Indonesia)
    |
    */

    'business_phone' => env('WHATSAPP_BUSINESS_PHONE', '6281234567890'),

    /*
    |--------------------------------------------------------------------------
    | WhatsApp Gateway Configuration (for sending notifications)
    |--------------------------------------------------------------------------
    |
    | Configure your WhatsApp Gateway API for sending automated messages.
    | Supported providers: Fonnte, Wablas, Qontak, or custom gateway.
    |
    */

    'gateway' => [
        'url' => env('WHATSAPP_GATEWAY_URL', 'https://api.fonnte.com/send'),
        'token' => env('WHATSAPP_GATEWAY_TOKEN', ''),
        'device' => env('WHATSAPP_GATEWAY_DEVICE', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Message Templates
    |--------------------------------------------------------------------------
    |
    | Pre-defined message templates for automated notifications.
    |
    */

    'templates' => [
        'ppdb_registration' => [
            'subject' => 'Pendaftaran PPDB Berhasil',
            'message' => "Assalamu'alaikum Bapak/Ibu {parent_name},\n\n" .
                         "Pendaftaran PPDB untuk ananda *{student_name}* telah kami terima.\n\n" .
                         "📋 No. Registrasi: *{registration_number}*\n" .
                         "📅 Tanggal Daftar: {registration_date}\n\n" .
                         "Selanjutnya, mohon menunggu informasi seleksi yang akan kami sampaikan melalui WhatsApp ini.\n\n" .
                         "Jazakumullah khairan.\n" .
                         "_MI Miftahul Ulum Tegalsari_",
        ],

        'ppdb_accepted' => [
            'subject' => 'Selamat! Diterima di MI Miftahul Ulum',
            'message' => "Assalamu'alaikum Bapak/Ibu {parent_name},\n\n" .
                         "Alhamdulillah, ananda *{student_name}* dinyatakan *DITERIMA* sebagai siswa/i baru MI Miftahul Ulum Tegalsari.\n\n" .
                         "📋 No. Registrasi: *{registration_number}*\n\n" .
                         "Langkah selanjutnya:\n" .
                         "1. Daftar ulang mulai tanggal {reregistration_date}\n" .
                         "2. Siapkan dokumen yang diperlukan\n" .
                         "3. Hubungi kami jika ada pertanyaan\n\n" .
                         "Selamat bergabung di keluarga besar MI Miftahul Ulum!\n\n" .
                         "Jazakumullah khairan.\n" .
                         "_MI Miftahul Ulum Tegalsari_",
        ],

        'attendance_absent' => [
            'subject' => 'Pemberitahuan Ketidakhadiran',
            'message' => "Assalamu'alaikum Bapak/Ibu {parent_name},\n\n" .
                         "Kami informasikan bahwa ananda *{student_name}* kelas *{class_name}* tidak hadir di madrasah pada hari ini ({date}).\n\n" .
                         "Status: *{status}*\n" .
                         "Keterangan: {remarks}\n\n" .
                         "Mohon konfirmasi atau hubungi wali kelas untuk informasi lebih lanjut.\n\n" .
                         "Jazakumullah khairan.\n" .
                         "_MI Miftahul Ulum Tegalsari_",
        ],

        'new_announcement' => [
            'subject' => 'Pengumuman Baru',
            'message' => "Assalamu'alaikum Bapak/Ibu,\n\n" .
                         "📢 *{title}*\n\n" .
                         "{content}\n\n" .
                         "Untuk informasi lengkap, silakan kunjungi website kami.\n\n" .
                         "Jazakumullah khairan.\n" .
                         "_MI Miftahul Ulum Tegalsari_",
        ],
    ],

];
