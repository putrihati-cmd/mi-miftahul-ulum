<?php

namespace App\Http\Controllers;

use App\Models\PpdbRegistration;
use Illuminate\Http\Request;

/**
 * PpdbRegistrationController
 * 
 * Controller untuk form pendaftaran PPDB publik
 */
class PpdbRegistrationController extends Controller
{
    /**
     * Tampilkan form pendaftaran
     */
    public function create()
    {
        return view('ppdb.daftar');
    }

    /**
     * Simpan pendaftaran baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'alamat' => 'required|string|max:1000',
            'nama_orang_tua' => 'required|string|max:255',
            'nomor_wa' => 'required|string|max:20|regex:/^[0-9+-]+$/',
            'email' => 'nullable|email|max:255',
            'asal_sekolah' => 'nullable|string|max:255',
        ], [
            'nama_lengkap.required' => 'Nama lengkap anak wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before' => 'Tanggal lahir tidak valid.',
            'alamat.required' => 'Alamat wajib diisi.',
            'nama_orang_tua.required' => 'Nama orang tua wajib diisi.',
            'nomor_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'nomor_wa.regex' => 'Format nomor WhatsApp tidak valid.',
            'email.email' => 'Format email tidak valid.',
        ]);

        // Simpan pendaftaran
        PpdbRegistration::create($validated);

        return redirect()
            ->route('ppdb.sukses')
            ->with('success', 'Pendaftaran berhasil dikirim!');
    }

    /**
     * Halaman sukses setelah pendaftaran
     */
    public function success()
    {
        return view('ppdb.sukses');
    }
}
