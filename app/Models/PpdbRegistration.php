<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * PpdbRegistration
 * 
 * Model untuk data pendaftaran PPDB online
 */
class PpdbRegistration extends Model
{
    /**
     * Kolom yang bisa diisi massal
     */
    protected $fillable = [
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'nama_orang_tua',
        'nomor_wa',
        'email',
        'asal_sekolah',
        'tahun_ajaran',
        'status',
    ];

    /**
     * Type casting
     */
    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Status labels dalam Bahasa Indonesia
     */
    public const STATUS_LABELS = [
        'baru' => 'Pendaftaran Baru',
        'diproses' => 'Sedang Diproses',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
    ];

    /**
     * Status colors untuk badge
     */
    public const STATUS_COLORS = [
        'baru' => 'blue',
        'diproses' => 'yellow',
        'diterima' => 'green',
        'ditolak' => 'red',
    ];

    /**
     * Scope: Filter by status
     */
    public function scopeOfStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Filter by tahun ajaran
     */
    public function scopeOfTahunAjaran($query, string $tahunAjaran)
    {
        return $query->where('tahun_ajaran', $tahunAjaran);
    }

    /**
     * Accessor: Label status
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    /**
     * Accessor: Color status
     */
    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'gray';
    }

    /**
     * Accessor: Jenis kelamin lengkap
     */
    public function getJenisKelaminLengkapAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Accessor: Usia saat ini
     */
    public function getUsiaAttribute(): int
    {
        return $this->tanggal_lahir->age;
    }
}
