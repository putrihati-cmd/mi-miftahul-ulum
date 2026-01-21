<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            // Ruangan
            [
                'name' => 'Ruang Kelas',
                'type' => 'ruangan',
                'description' => 'Ruang kelas nyaman dengan ventilasi baik, dilengkapi meja, kursi, papan tulis, dan AC/kipas angin.',
                'quantity' => 12,
                'capacity' => 30,
                'condition' => 'baik',
                'is_available' => true,
                'order' => 1,
            ],
            [
                'name' => 'Perpustakaan',
                'type' => 'ruangan',
                'description' => 'Perpustakaan dengan koleksi lebih dari 2.000 buku pelajaran, cerita islami, dan ensiklopedia anak.',
                'quantity' => 1,
                'capacity' => 40,
                'condition' => 'baik',
                'is_available' => true,
                'order' => 2,
            ],
            [
                'name' => 'Laboratorium Komputer',
                'type' => 'ruangan',
                'description' => 'Lab komputer dengan 20 unit PC untuk pembelajaran TIK dan akses internet.',
                'quantity' => 1,
                'capacity' => 20,
                'condition' => 'baik',
                'is_available' => true,
                'order' => 3,
            ],
            [
                'name' => 'Musholla',
                'type' => 'ruangan',
                'description' => 'Tempat ibadah untuk sholat berjamaah dan kegiatan keagamaan.',
                'quantity' => 1,
                'capacity' => 100,
                'condition' => 'baik',
                'is_available' => true,
                'order' => 4,
            ],
            [
                'name' => 'Ruang Guru',
                'type' => 'ruangan',
                'description' => 'Ruang kerja guru dengan meja individual dan fasilitas pendukung.',
                'quantity' => 1,
                'capacity' => 15,
                'condition' => 'baik',
                'is_available' => true,
                'order' => 5,
            ],
            [
                'name' => 'Ruang Kepala Madrasah',
                'type' => 'ruangan',
                'description' => 'Ruang kerja kepala madrasah untuk administrasi dan pertemuan.',
                'quantity' => 1,
                'capacity' => 5,
                'condition' => 'baik',
                'is_available' => true,
                'order' => 6,
            ],
            [
                'name' => 'UKS (Unit Kesehatan Sekolah)',
                'type' => 'ruangan',
                'description' => 'Ruang kesehatan dengan tempat tidur, obat P3K, dan peralatan medis dasar.',
                'quantity' => 1,
                'capacity' => 4,
                'condition' => 'baik',
                'is_available' => true,
                'order' => 7,
            ],
            [
                'name' => 'Kantin',
                'type' => 'ruangan',
                'description' => 'Kantin sekolah yang menyediakan makanan sehat dan halal.',
                'quantity' => 1,
                'capacity' => 50,
                'condition' => 'baik',
                'is_available' => true,
                'order' => 8,
            ],
            // Area
            [
                'name' => 'Lapangan Serbaguna',
                'type' => 'area',
                'description' => 'Lapangan untuk upacara, olahraga, dan kegiatan outdoor.',
                'quantity' => 1,
                'capacity' => 300,
                'condition' => 'baik',
                'is_available' => true,
                'order' => 9,
            ],
            [
                'name' => 'Taman Sekolah',
                'type' => 'area',
                'description' => 'Area hijau dengan tanaman dan tempat duduk untuk belajar outdoor.',
                'quantity' => 1,
                'capacity' => 30,
                'condition' => 'baik',
                'is_available' => true,
                'order' => 10,
            ],
            // Peralatan
            [
                'name' => 'Komputer',
                'type' => 'peralatan',
                'description' => 'Unit komputer untuk pembelajaran TIK.',
                'quantity' => 20,
                'capacity' => null,
                'condition' => 'baik',
                'is_available' => true,
                'order' => 11,
            ],
            [
                'name' => 'Proyektor LCD',
                'type' => 'peralatan',
                'description' => 'Proyektor untuk presentasi dan pembelajaran multimedia.',
                'quantity' => 6,
                'capacity' => null,
                'condition' => 'baik',
                'is_available' => true,
                'order' => 12,
            ],
            [
                'name' => 'Sound System',
                'type' => 'peralatan',
                'description' => 'Perangkat audio untuk kegiatan dan pengumuman.',
                'quantity' => 2,
                'capacity' => null,
                'condition' => 'baik',
                'is_available' => true,
                'order' => 13,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }
    }
}
