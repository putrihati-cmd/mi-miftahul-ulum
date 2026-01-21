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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            
            // Core content
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('excerpt', 500)->nullable(); // Ringkasan emosional
            $table->longText('body');
            
            // Media
            $table->string('cover_image')->nullable();
            
            // Content type: story, article, announcement
            $table->enum('type', ['story', 'article', 'announcement'])->default('story');
            
            // Publishing
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
            
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['type', 'published_at']);
            $table->index('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
