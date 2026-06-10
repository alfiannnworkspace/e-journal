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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel articles
            $table->foreignId('article_id')->constrained('articles')->onDelete('cascade');
            
            // Relasi ke tabel users (khusus yang memiliki role reviewer)
            $table->foreignId('reviewer_id')->constrained('users')->onDelete('cascade');
            
            $table->integer('round')->default(1); // Putaran review ke-1, ke-2, dst.
            $table->text('notes_to_author')->nullable(); // Catatan perbaikan untuk penulis
            $table->text('notes_to_editor')->nullable(); // Catatan rahasia untuk editor
            $table->string('reviewer_file_path')->nullable(); // Upload PDF yang sudah dikomentari
            
            // Rekomendasi hasil review
            $table->enum('recommendation', ['accept', 'revision', 'resubmit', 'reject'])->nullable();
            
            // Status penugasan reviewer
            $table->enum('status', ['assigned', 'in_progress', 'completed'])->default('assigned');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
