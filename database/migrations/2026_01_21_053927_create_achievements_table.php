<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('category', ['academic', 'non_academic', 'school']); // Kategori
            $table->enum('level', ['sekolah', 'kecamatan', 'kabupaten', 'provinsi', 'nasional', 'internasional']);
            $table->string('participant'); // Nama siswa/tim
            $table->string('competition'); // Nama lomba
            $table->string('organizer')->nullable(); // Penyelenggara
            $table->enum('rank', ['juara_1', 'juara_2', 'juara_3', 'harapan_1', 'harapan_2', 'harapan_3', 'partisipan'])->nullable();
            $table->date('achieved_at');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
            
            $table->index('category');
            $table->index('level');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
