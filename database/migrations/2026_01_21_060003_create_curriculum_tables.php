<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel struktur kurikulum
        Schema::create('curriculum_structures', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->enum('type', ['wajib', 'muatan_lokal', 'kepesantrenan']);
            $table->integer('grade');
            $table->integer('hours_per_week');
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // Tabel kalender akademik
        Schema::create('academic_calendars', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['semester', 'libur', 'ujian', 'ppdb', 'kegiatan']);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('color')->default('#10b981');
            $table->timestamps();
        });

        // Tabel dokumen kurikulum
        Schema::create('curriculum_documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('type', ['kosp', 'atp', 'prota', 'promes', 'silabus', 'modul_ajar']);
            $table->text('description')->nullable();
            $table->string('file')->nullable();
            $table->text('content')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_structures');
        Schema::dropIfExists('academic_calendars');
        Schema::dropIfExists('curriculum_documents');
    }
};
