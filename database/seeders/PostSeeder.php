<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

/**
 * PostSeeder
 * 
 * Sample content untuk sistem storytelling sekolah
 */
class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // =========================================
        // STORIES - Cerita kehidupan sekolah
        // =========================================
        
        Post::create([
            'title' => 'Momen Haru: Wisuda Tahfidz Kelas 6',
            'slug' => 'wisuda-tahfidz-kelas-6',
            'excerpt' => 'Pagi itu mata para orang tua berkaca-kaca menyaksikan buah hati mereka melantunkan ayat suci Al-Quran dengan indah.',
            'body' => '<p>Pagi itu, aula MI Miftahul Ulum dipenuhi suasana haru dan kebahagiaan. Sebanyak 35 siswa kelas 6 telah berhasil menyelesaikan hafalan Juz Amma mereka setelah 6 tahun perjalanan menuntut ilmu.</p>

<p>Para orang tua duduk di barisan depan, sebagian terlihat mengusap air mata saat putra-putri mereka berdiri di atas panggung, melantunkan ayat-ayat Al-Quran dengan penuh khusyuk.</p>

<p>"Ini adalah momen yang tidak akan pernah kami lupakan," ujar Ibu Fatimah, orang tua dari Ananda Ahmad. "Melihat anak kami bisa menghafal Al-Quran, rasanya semua pengorbanan selama ini terbayar."</p>

<p>Kepala Madrasah, H. Ahmad Fauzi, S.Pd.I, dalam sambutannya menyampaikan bahwa pencapaian ini adalah buah dari kerjasama antara guru, orang tua, dan tentunya usaha gigih para siswa.</p>

<p>"Hafalan Quran ini adalah bekal seumur hidup. Di manapun mereka berada, Al-Quran akan menjadi teman dan penuntun jalan mereka."</p>',
            'cover_image' => null,
            'type' => 'story',
            'is_featured' => true,
            'published_at' => now()->subDays(5),
        ]);

        Post::create([
            'title' => 'Saat Kelas 1 Pertama Kali Belajar Sholat',
            'slug' => 'kelas-1-belajar-sholat',
            'excerpt' => 'Dengan gerakan yang masih tertatih-tatih, para siswa kelas 1 mulai mengenal indahnya sholat berjamaah.',
            'body' => '<p>Musholla MI Miftahul Ulum pagi itu terlihat berbeda. Bukan karena ramai, tapi karena suara-suara kecil yang mencoba mengikuti bacaan imam dengan penuh semangat.</p>

<p>Para siswa kelas 1 yang baru 2 bulan bergabung, hari ini untuk pertama kalinya praktik sholat Dhuha berjamaah. Gerakan mereka masih tertatih, ada yang salah sujud, ada yang lupa iftirasy, tapi wajah mereka penuh dengan ketulusan.</p>

<p>Ustadzah Maryam dengan sabar membimbing satu per satu. "Tidak apa-apa salah, yang penting terus belajar. Allah melihat usaha kalian."</p>

<p>Inilah fondasi yang kami tanamkan sejak dini: cinta pada ibadah, bukan sekadar tahu caranya.</p>',
            'cover_image' => null,
            'type' => 'story',
            'is_featured' => true,
            'published_at' => now()->subDays(10),
        ]);

        Post::create([
            'title' => 'Ketika Anak-anak Berbagi di Panti Asuhan',
            'slug' => 'berbagi-di-panti-asuhan',
            'excerpt' => 'Bukan tentang jumlah yang diberikan, tapi tentang hati yang belajar berbagi.',
            'body' => '<p>Sabtu lalu, siswa kelas 4-6 MI Miftahul Ulum mengunjungi Panti Asuhan Darul Yatama. Mereka membawa hasil tabungan selama sebulan untuk dibagikan.</p>

<p>Yang membuat kami bangga bukan jumlah uangnya - hanya beberapa ratus ribu rupiah dari kumpulan uang jajan mereka. Yang membuat kami bangga adalah prosesnya.</p>

<p>"Bu, saya mau kasih yang lebih besar. Boleh tidak minggu depan saya bawa uang lagi?" tanya Ananda Zahra dengan mata berbinar.</p>

<p>Inilah pendidikan karakter yang sesungguhnya. Bukan ceramah, tapi pengalaman langsung yang menyentuh hati.</p>',
            'cover_image' => null,
            'type' => 'story',
            'is_featured' => false,
            'published_at' => now()->subDays(15),
        ]);

        // =========================================
        // ARTICLES - Artikel edukatif untuk orang tua
        // =========================================

        Post::create([
            'title' => 'Mengapa Kami Tidak Memberikan PR Berlebihan?',
            'slug' => 'mengapa-tidak-pr-berlebihan',
            'excerpt' => 'Filosofi pendidikan kami: anak perlu waktu untuk bermain, mengeksplorasi, dan menjadi anak-anak.',
            'body' => '<p>Banyak orang tua bertanya mengapa kami jarang memberikan PR kepada siswa, terutama di kelas rendah. Bukankah PR penting untuk latihan?</p>

<h3>Filosofi Kami</h3>

<p>Kami percaya bahwa waktu anak di rumah adalah waktu untuk keluarga. Waktu untuk bermain, bercerita dengan orang tua, dan mengeksplorasi dunia dengan cara mereka sendiri.</p>

<p>Pembelajaran yang bermakna terjadi di sekolah, dengan bimbingan guru yang terlatih. Di rumah, anak bisa menerapkan apa yang mereka pelajari melalui aktivitas sehari-hari bersama keluarga.</p>

<h3>Apa yang Bisa Orang Tua Lakukan?</h3>

<ul>
<li>Membacakan buku cerita sebelum tidur</li>
<li>Mengajak anak sholat berjamaah</li>
<li>Berdiskusi tentang kegiatan hari ini</li>
<li>Bermain bersama tanpa gadget</li>
</ul>

<p>Ini jauh lebih berharga dari 10 lembar PR matematika.</p>',
            'cover_image' => null,
            'type' => 'article',
            'is_featured' => true,
            'published_at' => now()->subDays(7),
        ]);

        Post::create([
            'title' => 'Cara Kami Menangani Anak yang Kesulitan Membaca',
            'slug' => 'menangani-kesulitan-membaca',
            'excerpt' => 'Setiap anak punya ritme belajar berbeda. Tugas kita adalah menemukan cara yang tepat.',
            'body' => '<p>Tidak semua anak bisa membaca lancar di usia 7 tahun. Beberapa perlu waktu lebih, dan itu tidak apa-apa.</p>

<h3>Pendekatan Kami</h3>

<p>Di MI Miftahul Ulum, kami memiliki program pendampingan khusus untuk siswa yang membutuhkan bantuan ekstra dalam membaca:</p>

<ul>
<li><strong>Asesmen Individual</strong> - Kami mengidentifikasi di mana kesulitan terjadi</li>
<li><strong>Pendampingan 1:3</strong> - Guru khusus dengan maksimal 3 siswa</li>
<li><strong>Metode Multisensori</strong> - Belajar melalui berbagai indera</li>
<li><strong>Komunikasi dengan Orang Tua</strong> - Update progress secara berkala</li>
</ul>

<p>Jika putra/putri Anda mengalami kesulitan, jangan khawatir. Hubungi wali kelas untuk mendiskusikan langkah terbaik bersama.</p>',
            'cover_image' => null,
            'type' => 'article',
            'is_featured' => false,
            'published_at' => now()->subDays(12),
        ]);

        // =========================================
        // ANNOUNCEMENTS - Pengumuman penting
        // =========================================

        Post::create([
            'title' => 'Pendaftaran Siswa Baru Tahun Ajaran 2026/2027 Dibuka',
            'slug' => 'ppdb-2026-2027',
            'excerpt' => 'Bergabunglah dengan keluarga besar MI Miftahul Ulum. Kuota terbatas.',
            'body' => '<p>Assalamualaikum Warahmatullahi Wabarakatuh</p>

<p>Dengan ini kami mengumumkan bahwa pendaftaran siswa baru untuk tahun ajaran 2026/2027 telah dibuka.</p>

<h3>Jadwal Pendaftaran</h3>
<ul>
<li><strong>Gelombang 1:</strong> 1 Februari - 31 Maret 2026</li>
<li><strong>Gelombang 2:</strong> 1 April - 31 Mei 2026 (jika kuota masih tersedia)</li>
</ul>

<h3>Persyaratan</h3>
<ul>
<li>Usia minimal 6 tahun pada Juli 2026</li>
<li>Fotokopi akta kelahiran</li>
<li>Fotokopi KK</li>
<li>Pas foto 3x4 (4 lembar)</li>
</ul>

<h3>Biaya Pendaftaran</h3>
<p>Rp 150.000 (tidak dapat dikembalikan)</p>

<p>Untuk informasi lebih lanjut, silakan hubungi bagian administrasi di (0333) 123-4567 atau WhatsApp 0812-3456-7890.</p>

<p>Wassalamualaikum Warahmatullahi Wabarakatuh</p>',
            'cover_image' => null,
            'type' => 'announcement',
            'is_featured' => true,
            'published_at' => now()->subDays(3),
        ]);

        Post::create([
            'title' => 'Libur Semester Genap 2025/2026',
            'slug' => 'libur-semester-genap-2025-2026',
            'excerpt' => 'Informasi jadwal libur semester dan kegiatan pasca-libur.',
            'body' => '<p>Diberitahukan kepada seluruh wali murid bahwa libur semester genap akan berlangsung pada:</p>

<p><strong>Tanggal: 15 Juni - 15 Juli 2026</strong></p>

<p>Kegiatan belajar mengajar akan dimulai kembali pada tanggal 16 Juli 2026.</p>

<h3>Pembagian Rapor</h3>
<p>Pembagian rapor semester genap akan dilaksanakan pada tanggal 14 Juni 2026 pukul 08.00 WIB. Wali murid diharapkan hadir untuk mengambil rapor.</p>

<p>Terima kasih atas kerjasama yang baik selama ini.</p>',
            'cover_image' => null,
            'type' => 'announcement',
            'is_featured' => false,
            'published_at' => now()->subDays(20),
        ]);
    }
}
