<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ppdb_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('nama_orang_tua');
            $table->string('nomor_wa');
            $table->string('email')->nullable();
            $table->string('asal_sekolah')->nullable();
            $table->string('tahun_ajaran')->default('2026/2027');
            $table->enum('status', ['baru', 'diproses', 'diterima', 'ditolak'])->default('baru');
            $table->timestamps();
            
            // Index for filtering
            $table->index('status');
            $table->index('tahun_ajaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppdb_registrations');
    }
};
