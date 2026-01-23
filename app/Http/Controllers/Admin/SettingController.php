<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->groupBy('group');
        
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.*' => 'nullable|string',
        ]);

        foreach ($validated['settings'] as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil disimpan!');
    }

    /**
     * WhatsApp Settings Page
     */
    public function whatsapp()
    {
        $settings = [
            'whatsapp_phone' => Setting::get('whatsapp_phone', '6281234567890'),
            'whatsapp_message' => Setting::get('whatsapp_message', "Assalamu'alaikum, saya ingin bertanya tentang MI Miftahul Ulum Tegalsari."),
            'whatsapp_ppdb_message' => Setting::get('whatsapp_ppdb_message', "Assalamu'alaikum, saya ingin bertanya tentang informasi PPDB."),
            'whatsapp_enabled' => Setting::get('whatsapp_enabled', true),
        ];

        return view('admin.settings.whatsapp', compact('settings'));
    }

    public function updateWhatsapp(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_phone' => 'required|string|max:20',
            'whatsapp_message' => 'required|string|max:500',
            'whatsapp_ppdb_message' => 'required|string|max:500',
            'whatsapp_enabled' => 'boolean',
        ]);

        Setting::set('whatsapp_phone', $validated['whatsapp_phone'], 'whatsapp');
        Setting::set('whatsapp_message', $validated['whatsapp_message'], 'whatsapp');
        Setting::set('whatsapp_ppdb_message', $validated['whatsapp_ppdb_message'], 'whatsapp');
        Setting::set('whatsapp_enabled', $request->boolean('whatsapp_enabled') ? '1' : '0', 'whatsapp');

        return redirect()->route('admin.settings.whatsapp')
            ->with('success', 'Pengaturan WhatsApp berhasil disimpan!');
    }

    /**
     * General Settings Page
     */
    public function general()
    {
        $settings = [
            'school_name' => Setting::get('school_name', 'MI Miftahul Ulum Tegalsari'),
            'school_address' => Setting::get('school_address', 'Desa Tegalsari, Kec. Tegalsari, Kab. Banyuwangi'),
            'school_phone' => Setting::get('school_phone', '0333-123456'),
            'school_email' => Setting::get('school_email', 'info@mimiftahululum.sch.id'),
            'school_description' => Setting::get('school_description', 'Madrasah Ibtidaiyah berbasis pesantren yang mengutamakan pendidikan Qurani, akhlak mulia, dan prestasi akademik.'),
        ];

        return view('admin.settings.general', compact('settings'));
    }

    public function updateGeneral(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'school_address' => 'required|string|max:500',
            'school_phone' => 'required|string|max:20',
            'school_email' => 'required|email|max:255',
            'school_description' => 'required|string|max:1000',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value, 'general');
        }

        return redirect()->route('admin.settings.general')
            ->with('success', 'Pengaturan umum berhasil disimpan!');
    }

    /**
     * Social Media Settings Page
     */
    public function socialMedia()
    {
        $settings = [
            'social_facebook' => Setting::get('social_facebook', ''),
            'social_instagram' => Setting::get('social_instagram', ''),
            'social_youtube' => Setting::get('social_youtube', ''),
            'social_twitter' => Setting::get('social_twitter', ''),
            'social_tiktok' => Setting::get('social_tiktok', ''),
        ];

        return view('admin.settings.social-media', compact('settings'));
    }

    public function updateSocialMedia(Request $request)
    {
        $validated = $request->validate([
            'social_facebook' => 'nullable|url|max:255',
            'social_instagram' => 'nullable|url|max:255',
            'social_youtube' => 'nullable|url|max:255',
            'social_twitter' => 'nullable|url|max:255',
            'social_tiktok' => 'nullable|url|max:255',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value ?? '', 'social');
        }

        return redirect()->route('admin.settings.social-media')
            ->with('success', 'Pengaturan media sosial berhasil disimpan!');
    }

    /**
     * Statistics Settings Page
     */
    public function statistics()
    {
        $settings = [
            'stats_students' => Setting::get('stats_students', '250'),
            'stats_teachers' => Setting::get('stats_teachers', '20'),
            'stats_achievements' => Setting::get('stats_achievements', '50'),
            'stats_years' => Setting::get('stats_years', '15'),
        ];

        return view('admin.settings.statistics', compact('settings'));
    }

    public function updateStatistics(Request $request)
    {
        $validated = $request->validate([
            'stats_students' => 'required|integer|min:0',
            'stats_teachers' => 'required|integer|min:0',
            'stats_achievements' => 'required|integer|min:0',
            'stats_years' => 'required|integer|min:0',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, (string) $value, 'stats');
        }

        return redirect()->route('admin.settings.statistics')
            ->with('success', 'Pengaturan statistik berhasil disimpan!');
    }

    /**
     * Privacy Policy Settings Page
     */
    public function privacyPolicy()
    {
        $settings = [
            'privacy_policy' => Setting::get('privacy_policy', $this->getDefaultPrivacyPolicy()),
            'terms_of_service' => Setting::get('terms_of_service', $this->getDefaultTerms()),
        ];

        return view('admin.settings.privacy-policy', compact('settings'));
    }

    public function updatePrivacyPolicy(Request $request)
    {
        $validated = $request->validate([
            'privacy_policy' => 'required|string',
            'terms_of_service' => 'required|string',
        ]);

        Setting::set('privacy_policy', $validated['privacy_policy'], 'legal');
        Setting::set('terms_of_service', $validated['terms_of_service'], 'legal');

        return redirect()->route('admin.settings.privacy-policy')
            ->with('success', 'Kebijakan privasi berhasil disimpan!');
    }

    private function getDefaultPrivacyPolicy(): string
    {
        return <<<'HTML'
<h2>Kebijakan Privasi</h2>
<p>MI Miftahul Ulum Tegalsari berkomitmen untuk melindungi privasi pengunjung website kami.</p>

<h3>Informasi yang Kami Kumpulkan</h3>
<p>Kami mengumpulkan informasi yang Anda berikan secara sukarela, seperti:</p>
<ul>
<li>Nama dan informasi kontak saat mengisi formulir PPDB</li>
<li>Alamat email saat menghubungi kami</li>
<li>Data anak saat pendaftaran siswa baru</li>
</ul>

<h3>Penggunaan Informasi</h3>
<p>Informasi yang kami kumpulkan digunakan untuk:</p>
<ul>
<li>Memproses pendaftaran siswa baru</li>
<li>Menghubungi wali murid terkait informasi sekolah</li>
<li>Meningkatkan layanan website kami</li>
</ul>

<h3>Keamanan Data</h3>
<p>Kami mengambil langkah-langkah yang wajar untuk melindungi informasi pribadi Anda dari akses tidak sah.</p>

<h3>Kontak</h3>
<p>Jika Anda memiliki pertanyaan tentang kebijakan privasi ini, silakan hubungi kami.</p>
HTML;
    }

    private function getDefaultTerms(): string
    {
        return <<<'HTML'
<h2>Syarat dan Ketentuan</h2>
<p>Dengan mengakses website MI Miftahul Ulum Tegalsari, Anda menyetujui syarat dan ketentuan berikut.</p>

<h3>Penggunaan Website</h3>
<p>Website ini disediakan untuk tujuan informasi tentang MI Miftahul Ulum Tegalsari.</p>

<h3>Hak Cipta</h3>
<p>Semua konten di website ini adalah milik MI Miftahul Ulum Tegalsari dan dilindungi hak cipta.</p>

<h3>Pendaftaran Online (PPDB)</h3>
<p>Data yang dimasukkan dalam formulir PPDB online harus akurat dan benar. Pihak sekolah berhak memverifikasi semua data yang diberikan.</p>

<h3>Perubahan Syarat</h3>
<p>Kami berhak mengubah syarat dan ketentuan ini sewaktu-waktu tanpa pemberitahuan sebelumnya.</p>
HTML;
    }
}

