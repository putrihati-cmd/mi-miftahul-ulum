<?php

namespace App\Http\Controllers;

/**
 * PpdbController
 * 
 * Controller untuk halaman PPDB (Penerimaan Peserta Didik Baru)
 * Versi trust-first - fokus pada narasi dan kepercayaan
 */
class PpdbController extends Controller
{
    /**
     * Tampilkan halaman PPDB
     */
    public function index()
    {
        return view('ppdb');
    }
}
