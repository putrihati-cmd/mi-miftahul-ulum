<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PpdbRegistration;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * PpdbController (Admin)
 * 
 * Kelola pendaftaran PPDB
 */
class PpdbController extends Controller
{
    /**
     * Tampilkan daftar pendaftaran
     */
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');
        
        $query = PpdbRegistration::latest();
        
        if ($status) {
            $query->ofStatus($status);
        }
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nama_orang_tua', 'like', "%{$search}%")
                  ->orWhere('nomor_wa', 'like', "%{$search}%");
            });
        }
        
        $registrations = $query->paginate(20);
        
        $stats = [
            'total' => PpdbRegistration::count(),
            'baru' => PpdbRegistration::ofStatus('baru')->count(),
            'diproses' => PpdbRegistration::ofStatus('diproses')->count(),
            'diterima' => PpdbRegistration::ofStatus('diterima')->count(),
            'ditolak' => PpdbRegistration::ofStatus('ditolak')->count(),
        ];
        
        return view('admin.ppdb.index', compact('registrations', 'stats', 'status', 'search'));
    }

    /**
     * Tampilkan detail pendaftaran
     */
    public function show(PpdbRegistration $ppdb)
    {
        return view('admin.ppdb.show', compact('ppdb'));
    }

    /**
     * Update status pendaftaran
     */
    public function updateStatus(Request $request, PpdbRegistration $ppdb)
    {
        $validated = $request->validate([
            'status' => 'required|in:baru,diproses,diterima,ditolak',
        ]);
        
        $ppdb->update(['status' => $validated['status']]);
        
        return redirect()
            ->back()
            ->with('success', 'Status pendaftaran berhasil diperbarui!');
    }

    /**
     * Hapus pendaftaran
     */
    public function destroy(PpdbRegistration $ppdb)
    {
        $ppdb->delete();
        
        return redirect()
            ->route('admin.ppdb.index')
            ->with('success', 'Data pendaftaran berhasil dihapus!');
    }

    /**
     * Export ke CSV
     */
    public function export(Request $request): StreamedResponse
    {
        $status = $request->get('status');
        
        $query = PpdbRegistration::latest();
        
        if ($status) {
            $query->ofStatus($status);
        }
        
        $registrations = $query->get();
        
        $filename = 'ppdb_' . now()->format('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];
        
        $callback = function() use ($registrations) {
            $file = fopen('php://output', 'w');
            
            // BOM for Excel UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header
            fputcsv($file, [
                'No',
                'Nama Lengkap',
                'Jenis Kelamin',
                'Tempat Lahir',
                'Tanggal Lahir',
                'Alamat',
                'Nama Orang Tua',
                'No. WhatsApp',
                'Email',
                'Asal Sekolah',
                'Tahun Ajaran',
                'Status',
                'Tanggal Daftar',
            ]);
            
            // Data
            $no = 1;
            foreach ($registrations as $reg) {
                fputcsv($file, [
                    $no++,
                    $reg->nama_lengkap,
                    $reg->jenis_kelamin_lengkap,
                    $reg->tempat_lahir,
                    $reg->tanggal_lahir->format('d/m/Y'),
                    $reg->alamat,
                    $reg->nama_orang_tua,
                    $reg->nomor_wa,
                    $reg->email ?? '-',
                    $reg->asal_sekolah ?? '-',
                    $reg->tahun_ajaran,
                    $reg->status_label,
                    $reg->created_at->format('d/m/Y H:i'),
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
