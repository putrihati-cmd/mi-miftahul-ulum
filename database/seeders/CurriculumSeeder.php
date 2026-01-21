<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CurriculumStructure;
use App\Models\AcademicCalendar;
use App\Models\CurriculumDocument;

class CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        // Struktur Kurikulum Kelas 1
        $class1 = [
            ['subject' => 'Pendidikan Agama Islam', 'type' => 'wajib', 'hours_per_week' => 4],
            ['subject' => 'Bahasa Indonesia', 'type' => 'wajib', 'hours_per_week' => 8],
            ['subject' => 'Matematika', 'type' => 'wajib', 'hours_per_week' => 6],
            ['subject' => 'IPAS', 'type' => 'wajib', 'hours_per_week' => 5],
            ['subject' => 'Pendidikan Pancasila', 'type' => 'wajib', 'hours_per_week' => 2],
            ['subject' => 'Seni & Budaya', 'type' => 'wajib', 'hours_per_week' => 3],
            ['subject' => 'PJOK', 'type' => 'wajib', 'hours_per_week' => 3],
            ['subject' => 'Bahasa Arab', 'type' => 'muatan_lokal', 'hours_per_week' => 2],
            ['subject' => 'Tahfidz Quran', 'type' => 'kepesantrenan', 'hours_per_week' => 4],
            ['subject' => 'Akhlak Tasawuf', 'type' => 'kepesantrenan', 'hours_per_week' => 2],
        ];

        // Create for all grades 1-6
        for ($grade = 1; $grade <= 6; $grade++) {
            foreach ($class1 as $i => $data) {
                CurriculumStructure::create([
                    'subject' => $data['subject'],
                    'type' => $data['type'],
                    'hours_per_week' => $data['hours_per_week'],
                    'grade' => $grade,
                    'order' => $i + 1,
                ]);
            }
        }

        // Kalender Akademik 2026/2027
        $calendars = [
            [
                'title' => 'Semester Ganjil 2026/2027',
                'description' => 'Semester 1 Tahun Ajaran 2026/2027',
                'type' => 'semester',
                'start_date' => '2026-07-13',
                'end_date' => '2026-12-18',
                'color' => '#3b82f6',
            ],
            [
                'title' => 'PPDB Gelombang 1',
                'description' => 'Pendaftaran Peserta Didik Baru Gelombang 1',
                'type' => 'ppdb',
                'start_date' => '2026-01-06',
                'end_date' => '2026-02-28',
                'color' => '#10b981',
            ],
            [
                'title' => 'Penilaian Tengah Semester Ganjil',
                'type' => 'ujian',
                'start_date' => '2026-09-21',
                'end_date' => '2026-09-30',
                'color' => '#f59e0b',
            ],
            [
                'title' => 'Penilaian Akhir Semester Ganjil',
                'type' => 'ujian',
                'start_date' => '2026-12-07',
                'end_date' => '2026-12-14',
                'color' => '#f59e0b',
            ],
            [
                'title' => 'Libur Semester Ganjil',
                'type' => 'libur',
                'start_date' => '2026-12-21',
                'end_date' => '2027-01-02',
                'color' => '#ef4444',
            ],
            [
                'title' => 'Peringatan Maulid Nabi Muhammad SAW',
                'type' => 'kegiatan',
                'start_date' => '2026-09-15',
                'color' => '#8b5cf6',
            ],
            [
                'title' => 'Pondok Ramadhan',
                'description' => 'Kegiatan pesantren kilat selama bulan Ramadhan',
                'type' => 'kegiatan',
                'start_date' => '2027-03-01',
                'end_date' => '2027-03-30',
                'color' => '#8b5cf6',
            ],
        ];

        foreach ($calendars as $calendar) {
            AcademicCalendar::create($calendar);
        }

        // Dokumen Kurikulum
        $documents = [
            [
                'title' => 'KOSP MI Miftahul Ulum Tegalsari',
                'slug' => 'kosp-mi-miftahul-ulum',
                'type' => 'kosp',
                'description' => 'Kurikulum Operasional Satuan Pendidikan MI Miftahul Ulum Tegalsari mengacu pada Kurikulum Merdeka dengan integrasi nilai-nilai kepesantrenan.',
                'content' => '<h2>Visi Kurikulum</h2><p>Mewujudkan peserta didik yang cerdas, berakhlak mulia, dan hafidz Quran.</p><h3>Karakteristik Kurikulum</h3><ul><li>Integrasi Kurikulum Merdeka dengan nilai kepesantrenan</li><li>Program Tahfidz Al-Quran sebagai keunggulan</li><li>Pembelajaran berbasis proyek</li></ul>',
                'is_published' => true,
            ],
            [
                'title' => 'Alur Tujuan Pembelajaran Bahasa Indonesia',
                'slug' => 'atp-bahasa-indonesia',
                'type' => 'atp',
                'description' => 'Alur Tujuan Pembelajaran mata pelajaran Bahasa Indonesia untuk kelas 1 sampai 6.',
                'is_published' => true,
            ],
            [
                'title' => 'Program Tahunan 2026/2027',
                'slug' => 'prota-2026-2027',
                'type' => 'prota',
                'description' => 'Program kerja tahunan madrasah tahun ajaran 2026/2027.',
                'is_published' => true,
            ],
        ];

        foreach ($documents as $doc) {
            CurriculumDocument::create($doc);
        }
    }
}
