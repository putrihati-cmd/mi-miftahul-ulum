<?php

namespace Database\Seeders;

use App\Models\Teacher;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\Achievement;
use App\Models\Extracurricular;
use Illuminate\Database\Seeder;

class SnpSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedTeachers();
        $this->seedGalleries();
        $this->seedAchievements();
        $this->seedExtracurriculars();
    }

    private function seedTeachers(): void
    {
        $teachers = [
            [
                'name' => 'H. Ahmad Fauzi, S.Pd.I, M.Pd',
                'gender' => 'L',
                'nip' => '196512151990031001',
                'position' => 'Kepala Madrasah',
                'education' => 'S2 Pendidikan Islam - UIN Surabaya',
                'bio' => 'Memimpin MI Miftahul Ulum sejak 2018 dengan visi menjadikan madrasah sebagai tempat tumbuh kembang generasi Qurani yang cerdas dan berakhlak mulia.',
                'certifications' => ['Sertifikasi Guru', 'Leadership Training'],
                'order' => 1,
            ],
            [
                'name' => 'Siti Aminah, S.Pd.I',
                'gender' => 'P',
                'position' => 'Guru Kelas 1',
                'education' => 'S1 PGMI - IAIN Jember',
                'certifications' => ['Sertifikasi Guru'],
                'order' => 2,
            ],
            [
                'name' => 'Muhammad Ridwan, S.Pd',
                'gender' => 'L',
                'position' => 'Guru Kelas 2',
                'education' => 'S1 PGSD - Universitas Jember',
                'order' => 3,
            ],
            [
                'name' => 'Fatimah Az-Zahra, S.Pd.I',
                'gender' => 'P',
                'position' => 'Guru Kelas 3',
                'education' => 'S1 PAI - UIN Malang',
                'certifications' => ['Sertifikasi Guru', 'Pelatihan Kurikulum Merdeka'],
                'order' => 4,
            ],
            [
                'name' => 'Abdullah Hasan, S.Ag',
                'gender' => 'L',
                'position' => 'Guru Kelas 4',
                'education' => 'S1 Pendidikan Agama Islam - STAI Banyuwangi',
                'order' => 5,
            ],
            [
                'name' => 'Khadijah Nur, S.Pd.I',
                'gender' => 'P',
                'position' => 'Guru Kelas 5',
                'education' => 'S1 PGMI - UIN Surabaya',
                'certifications' => ['Sertifikasi Guru'],
                'order' => 6,
            ],
            [
                'name' => 'Umar Said, S.Pd',
                'gender' => 'L',
                'position' => 'Guru Kelas 6',
                'education' => 'S1 PGSD - Universitas Negeri Surabaya',
                'certifications' => ['Sertifikasi Guru', 'Olimpiade Sains'],
                'order' => 7,
            ],
            [
                'name' => 'Hafidz Al-Quran',
                'gender' => 'L',
                'position' => 'Guru Tahfidz',
                'education' => 'Pondok Pesantren Darussalam',
                'order' => 8,
            ],
        ];

        foreach ($teachers as $data) {
            Teacher::create($data);
        }
    }

    private function seedGalleries(): void
    {
        $galleries = [
            [
                'title' => 'Wisuda Tahfidz Quran 2025',
                'description' => 'Acara wisuda para hafidz dan hafidzah yang telah menyelesaikan hafalan Al-Quran.',
                'event_date' => '2025-12-15',
            ],
            [
                'title' => 'Peringatan Maulid Nabi 1446 H',
                'description' => 'Rangkaian kegiatan memperingati kelahiran Nabi Muhammad SAW.',
                'event_date' => '2025-09-20',
            ],
            [
                'title' => 'Field Trip ke Kebun Binatang',
                'description' => 'Kunjungan edukatif siswa kelas 4-6 ke Banyuwangi Zoo.',
                'event_date' => '2025-11-10',
            ],
            [
                'title' => 'Lomba 17 Agustus 2025',
                'description' => 'Berbagai perlombaan menyambut Hari Kemerdekaan Indonesia.',
                'event_date' => '2025-08-17',
            ],
        ];

        foreach ($galleries as $data) {
            Gallery::create($data);
        }
    }

    private function seedAchievements(): void
    {
        $achievements = [
            [
                'title' => 'Juara 1 MTQ Tingkat Kabupaten',
                'category' => 'academic',
                'level' => 'kabupaten',
                'participant' => 'Ahmad Farel (Kelas 6)',
                'competition' => 'Musabaqah Tilawatil Quran',
                'organizer' => 'Kemenag Kabupaten Banyuwangi',
                'rank' => 'juara_1',
                'achieved_at' => '2025-10-15',
                'is_featured' => true,
            ],
            [
                'title' => 'Juara 2 Olimpiade Matematika',
                'category' => 'academic',
                'level' => 'kecamatan',
                'participant' => 'Aisyah Putri (Kelas 5)',
                'competition' => 'Olimpiade Matematika SD/MI',
                'organizer' => 'Dinas Pendidikan Kecamatan',
                'rank' => 'juara_2',
                'achieved_at' => '2025-09-20',
            ],
            [
                'title' => 'Juara 1 Lomba Kaligrafi',
                'category' => 'non_academic',
                'level' => 'kabupaten',
                'participant' => 'Muhammad Rizki (Kelas 6)',
                'competition' => 'Festival Seni Islam',
                'organizer' => 'Kemenag Kabupaten Banyuwangi',
                'rank' => 'juara_1',
                'achieved_at' => '2025-08-25',
                'is_featured' => true,
            ],
            [
                'title' => 'Juara 3 Lomba Pidato Bahasa Arab',
                'category' => 'academic',
                'level' => 'kabupaten',
                'participant' => 'Fatimah Zahra (Kelas 5)',
                'competition' => 'Pekan Bahasa Arab',
                'organizer' => 'KKMI Kabupaten Banyuwangi',
                'rank' => 'juara_3',
                'achieved_at' => '2025-07-10',
            ],
            [
                'title' => 'Juara 2 Lomba Pramuka Tingkat Kecamatan',
                'category' => 'non_academic',
                'level' => 'kecamatan',
                'participant' => 'Regu Pramuka Putra',
                'competition' => 'Jambore Kwartir Ranting',
                'organizer' => 'Kwartir Ranting Kecamatan',
                'rank' => 'juara_2',
                'achieved_at' => '2025-06-15',
            ],
            [
                'title' => 'Akreditasi A Madrasah',
                'category' => 'school',
                'level' => 'nasional',
                'participant' => 'MI Miftahul Ulum Tegalsari',
                'competition' => 'Akreditasi Madrasah',
                'organizer' => 'BAN-S/M',
                'achieved_at' => '2024-12-01',
                'is_featured' => true,
            ],
        ];

        foreach ($achievements as $data) {
            Achievement::create($data);
        }
    }

    private function seedExtracurriculars(): void
    {
        $extracurriculars = [
            [
                'name' => 'Tahfidz Quran',
                'icon' => '📖',
                'description' => 'Program unggulan menghafal Al-Quran dengan metode Tikrar dan Muroja\'ah. Target minimal hafalan 3 juz selama di MI.',
                'schedule' => 'Setiap hari setelah Sholat Dhuha',
                'coach' => 'Ustadz Hafidz Al-Quran',
                'is_featured' => true,
                'order' => 1,
            ],
            [
                'name' => 'Pramuka',
                'icon' => '⚜️',
                'description' => 'Kegiatan kepanduan untuk melatih kemandirian, kepemimpinan, dan kerjasama tim.',
                'schedule' => 'Sabtu, 07:30 - 09:30 WIB',
                'coach' => 'Kak Umar Said, S.Pd',
                'is_featured' => true,
                'order' => 2,
            ],
            [
                'name' => 'Hadrah & Sholawat',
                'icon' => '🎵',
                'description' => 'Seni musik Islami dengan rebana dan sholawat Nabi untuk melestarikan tradisi pesantren.',
                'schedule' => 'Kamis, 13:00 - 14:30 WIB',
                'coach' => 'Ustadz Abdullah Hasan',
                'is_featured' => true,
                'order' => 3,
            ],
            [
                'name' => 'Kaligrafi',
                'icon' => '🖌️',
                'description' => 'Seni menulis huruf Arab dengan indah dan artistik.',
                'schedule' => 'Rabu, 13:00 - 14:30 WIB',
                'coach' => 'Ustadzah Fatimah',
                'order' => 4,
            ],
            [
                'name' => 'Pencak Silat',
                'icon' => '🥋',
                'description' => 'Bela diri tradisional Indonesia untuk melatih fisik dan mental.',
                'schedule' => 'Jumat, 14:00 - 15:30 WIB',
                'coach' => 'Pelatih dari Perguruan Setia Hati',
                'order' => 5,
            ],
            [
                'name' => 'English Club',
                'icon' => '🌍',
                'description' => 'Klub bahasa Inggris untuk meningkatkan kemampuan speaking dan vocabulary.',
                'schedule' => 'Selasa, 13:00 - 14:00 WIB',
                'coach' => 'Miss Khadijah',
                'order' => 6,
            ],
            [
                'name' => 'Robotika Dasar',
                'icon' => '🤖',
                'description' => 'Pengenalan dunia robotika dan coding dasar untuk anak.',
                'schedule' => 'Sabtu, 10:00 - 11:30 WIB',
                'coach' => 'Pak Ridwan',
                'order' => 7,
            ],
        ];

        foreach ($extracurriculars as $data) {
            Extracurricular::create($data);
        }
    }
}
