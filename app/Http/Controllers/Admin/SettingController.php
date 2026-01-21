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
}
