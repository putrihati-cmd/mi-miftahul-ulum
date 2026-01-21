<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * PageSeeder
 * 
 * Sample halaman naratif untuk website sekolah
 */
class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Page::create([
            'title' => 'Tentang Kami',
            'slug' => 'tentang-kami',
            'body' => '<h2>Selamat Datang di MI Miftahul Ulum Tegalsari</h2>

<p>MI Miftahul Ulum berdiri sejak tahun 2008 dengan satu tekad: memberikan pendidikan terbaik yang memadukan ilmu pengetahuan modern dengan nilai-nilai keislaman yang kokoh.</p>

<p>Kami bukan sekadar sekolah. Kami adalah keluarga besar yang bersama-sama membimbing generasi penerus untuk menjadi insan yang cerdas, berakhlak mulia, dan bermanfaat bagi sesama.</p>

<h3>Apa yang Membuat Kami Berbeda?</h3>

<ul>
<li><strong>Kurikulum Terintegrasi</strong> - Perpaduan Kurikulum Merdeka dengan muatan kepesantrenan</li>
<li><strong>Hafalan Al-Quran</strong> - Target Juz Amma untuk setiap lulusan</li>
<li><strong>Guru yang Peduli</strong> - Rasio guru-siswa yang ideal untuk perhatian maksimal</li>
<li><strong>Lingkungan Islami</strong> - Pembiasaan ibadah dan akhlak dalam keseharian</li>
</ul>

<p>Bergabunglah bersama kami dalam perjalanan mendidik generasi terbaik.</p>',
        ]);

        Page::create([
            'title' => 'Cara Kami Mendidik',
            'slug' => 'cara-kami-mendidik',
            'body' => '<h2>Filosofi Pendidikan MI Miftahul Ulum</h2>

<p>Kami percaya bahwa setiap anak adalah amanah yang unik. Tugas kami bukan mencetak mereka dalam satu cetakan yang sama, tapi membantu mereka menemukan dan mengembangkan potensi terbaik yang Allah titipkan.</p>

<h3>Prinsip Pendidikan Kami</h3>

<h4>1. Belajar dengan Hati</h4>
<p>Sebelum ilmu masuk ke kepala, ia harus singgah di hati dulu. Kami menciptakan suasana belajar yang hangat dan menyenangkan, di mana anak merasa aman untuk bertanya, mencoba, dan sesekali salah.</p>

<h4>2. Praktik Lebih dari Teori</h4>
<p>Anak-anak belajar sholat dengan mempraktikkannya, bukan sekadar menghafalkan gerakannya. Mereka belajar berbagi dengan langsung memberikan, bukan sekadar mendengar ceramah tentang sedekah.</p>

<h4>3. Kolaborasi Guru-Orang Tua</h4>
<p>Pendidikan tidak berhenti di gerbang sekolah. Kami menjalin komunikasi intensif dengan orang tua karena kami yakin: pendidikan terbaik adalah kerjasama rumah dan sekolah.</p>

<h4>4. Menghargai Proses</h4>
<p>Tidak semua anak belajar dengan kecepatan yang sama. Kami memberikan ruang bagi setiap anak untuk tumbuh sesuai ritme mereka, tanpa tekanan dan label.</p>',
        ]);

        Page::create([
            'title' => 'Nilai dan Budaya',
            'slug' => 'nilai-dan-budaya',
            'body' => '<h2>Nilai-Nilai yang Kami Junjung</h2>

<p>Di MI Miftahul Ulum, ada nilai-nilai yang bukan sekadar ditempel di dinding, tapi benar-benar hidup dalam keseharian kami.</p>

<h3>🤲 Taqwa</h3>
<p>Segala yang kami lakukan dimulai dan diakhiri dengan mengingat Allah. Dari doa pembuka hingga sholat berjamaah, dari kejujuran dalam ujian hingga keikhlasan dalam berbagi.</p>

<h3>📚 Ilmu</h3>
<p>Kami menumbuhkan rasa cinta pada ilmu, bukan sekadar mengejar nilai. Anak-anak kami diajarkan bahwa belajar adalah ibadah seumur hidup.</p>

<h3>💕 Akhlak</h3>
<p>Sopan santun, menghormati yang lebih tua, menyayangi yang lebih muda, jujur, dan bertanggung jawab - ini bukan pelajaran tambahan, ini adalah inti dari semua yang kami ajarkan.</p>

<h3>🤝 Ukhuwah</h3>
<p>Kami adalah keluarga. Guru, siswa, orang tua, dan seluruh staf adalah bagian dari satu ukhuwah yang saling mendukung dan menjaga.</p>

<h3>Budaya Sekolah Kami</h3>

<ul>
<li>Senyum, salam, sapa setiap pagi</li>
<li>Sholat Dhuha bersama</li>
<li>Tilawah Al-Quran sebelum pelajaran</li>
<li>Makan siang bersama dengan adab</li>
<li>Kebersihan adalah tanggung jawab bersama</li>
</ul>',
        ]);

        Page::create([
            'title' => 'Profil Kepala Sekolah',
            'slug' => 'profil-kepala-sekolah',
            'body' => '<h2>H. Ahmad Fauzi, S.Pd.I</h2>
<p><em>Kepala MI Miftahul Ulum Tegalsari</em></p>

<h3>Salam dari Kepala Madrasah</h3>

<p>Assalamualaikum Warahmatullahi Wabarakatuh,</p>

<p>Selamat datang di MI Miftahul Ulum Tegalsari. Sebagai kepala madrasah, saya sangat bersyukur atas kepercayaan yang diberikan oleh para orang tua untuk bersama-sama mendidik putra-putri mereka.</p>

<p>Tugas kita sebagai pendidik bukan sekadar mentransfer pengetahuan. Tugas kita adalah membantu anak-anak menemukan jati diri mereka, mengembangkan potensi yang Allah berikan, dan menjadi insan yang bermanfaat bagi sesama.</p>

<p>Di MI Miftahul Ulum, kami berkomitmen untuk menciptakan lingkungan belajar yang aman, menyenangkan, dan penuh kasih sayang. Kami percaya bahwa setiap anak berhak mendapatkan yang terbaik.</p>

<p>Pintu madrasah selalu terbuka bagi siapapun yang ingin mengenal kami lebih dekat. Silakan datang, bertanya, atau sekadar berkunjung. Kami akan senang menerima Anda.</p>

<p>Wassalamualaikum Warahmatullahi Wabarakatuh</p>

<h3>Latar Belakang</h3>
<ul>
<li>S1 Pendidikan Agama Islam - IAIN Jember (2001)</li>
<li>Guru di MI Miftahul Ulum sejak 2005</li>
<li>Kepala Madrasah sejak 2015</li>
<li>Pengurus MUI Kecamatan Tegalsari</li>
</ul>',
        ]);
    }
}
