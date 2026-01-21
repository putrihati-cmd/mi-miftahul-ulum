<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Guardian;
use App\Models\Attendance;
use App\Models\StudentGrade;
use App\Models\GuardianMessage;
use Illuminate\Support\Facades\Hash;

class PortalSeeder extends Seeder
{
    public function run(): void
    {
        // Create parent user 1
        $user1 = User::create([
            'name' => 'Bapak Ahmad',
            'email' => 'ahmad@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $guardian1 = Guardian::create([
            'user_id' => $user1->id,
            'name' => 'Ahmad bin Abdullah',
            'phone' => '081234567890',
            'email' => 'ahmad@example.com',
            'relation' => 'ayah',
            'occupation' => 'Wiraswasta',
        ]);

        // Create students
        $student1 = Student::create([
            'nisn' => '0012345678',
            'nis' => '2024001',
            'name' => 'Muhammad Zaki',
            'gender' => 'L',
            'birth_date' => '2016-05-15',
            'birth_place' => 'Banyuwangi',
            'address' => 'Jl. Tegalsari No. 10, Banyuwangi',
            'grade' => 4,
            'class_name' => 'A',
            'status' => 'aktif',
        ]);

        $student2 = Student::create([
            'nisn' => '0012345679',
            'nis' => '2024002',
            'name' => 'Aisyah Putri',
            'gender' => 'P',
            'birth_date' => '2018-08-20',
            'birth_place' => 'Banyuwangi',
            'address' => 'Jl. Tegalsari No. 10, Banyuwangi',
            'grade' => 2,
            'class_name' => 'A',
            'status' => 'aktif',
        ]);

        // Link guardian to students
        $guardian1->students()->attach([$student1->id, $student2->id]);

        // Create parent user 2
        $user2 = User::create([
            'name' => 'Ibu Fatimah',
            'email' => 'fatimah@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $guardian2 = Guardian::create([
            'user_id' => $user2->id,
            'name' => 'Fatimah binti Hasan',
            'phone' => '081234567891',
            'email' => 'fatimah@example.com',
            'relation' => 'ibu',
            'occupation' => 'Guru',
        ]);

        $student3 = Student::create([
            'nisn' => '0012345680',
            'nis' => '2024003',
            'name' => 'Abdullah Rahman',
            'gender' => 'L',
            'birth_date' => '2017-03-10',
            'birth_place' => 'Banyuwangi',
            'address' => 'Jl. Mawar No. 5, Banyuwangi',
            'grade' => 3,
            'class_name' => 'B',
            'status' => 'aktif',
        ]);

        $guardian2->students()->attach($student3->id);

        // Create attendance data for January 2026
        $students = [$student1, $student2, $student3];
        $statuses = ['hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'sakit', 'izin', 'hadir', 'hadir', 'hadir'];
        
        foreach ($students as $student) {
            for ($day = 1; $day <= 20; $day++) {
                $date = now()->startOfMonth()->addDays($day - 1);
                if ($date->isWeekday()) {
                    Attendance::create([
                        'student_id' => $student->id,
                        'date' => $date,
                        'status' => $statuses[array_rand($statuses)],
                    ]);
                }
            }
        }

        // Create grades for student 1
        $subjects = [
            'Pendidikan Agama Islam',
            'Bahasa Indonesia',
            'Matematika',
            'IPAS',
            'Pendidikan Pancasila',
            'Bahasa Arab',
            'Tahfidz Quran',
        ];

        foreach ($subjects as $subject) {
            $uts = rand(70, 95);
            $uas = rand(70, 95);
            $daily = rand(75, 90);
            $final = round(($daily * 0.3) + ($uts * 0.3) + ($uas * 0.4));
            
            StudentGrade::create([
                'student_id' => $student1->id,
                'subject' => $subject,
                'semester' => 'ganjil',
                'year' => 2026,
                'uts' => $uts,
                'uas' => $uas,
                'daily_average' => $daily,
                'final_score' => $final,
            ]);
        }

        // Create some grades for other students
        foreach ([$student2, $student3] as $student) {
            foreach (array_slice($subjects, 0, 4) as $subject) {
                $uts = rand(70, 95);
                $uas = rand(70, 95);
                $daily = rand(75, 90);
                $final = round(($daily * 0.3) + ($uts * 0.3) + ($uas * 0.4));
                
                StudentGrade::create([
                    'student_id' => $student->id,
                    'subject' => $subject,
                    'semester' => 'ganjil',
                    'year' => 2026,
                    'uts' => $uts,
                    'uas' => $uas,
                    'daily_average' => $daily,
                    'final_score' => $final,
                ]);
            }
        }

        // Create sample messages
        GuardianMessage::create([
            'guardian_id' => $guardian1->id,
            'student_id' => $student1->id,
            'subject' => 'Izin tidak masuk',
            'message' => 'Assalamualaikum Bu Guru, mohon izin anak saya Muhammad Zaki tidak dapat masuk sekolah hari ini karena sakit demam. Terima kasih.',
            'reply' => 'Waalaikumsalam Bapak Ahmad, baik saya catat. Semoga Zaki lekas sembuh. Tugas yang tertinggal bisa diambil besok.',
            'replied_at' => now()->subDays(2),
            'is_read' => true,
        ]);

        GuardianMessage::create([
            'guardian_id' => $guardian1->id,
            'student_id' => $student1->id,
            'subject' => 'Pertanyaan tentang PR Matematika',
            'message' => 'Assalamualaikum, saya ingin bertanya tentang PR Matematika halaman 45. Anak saya kesulitan mengerjakan soal nomor 5. Mohon penjelasannya.',
            'is_read' => false,
        ]);
    }
}
