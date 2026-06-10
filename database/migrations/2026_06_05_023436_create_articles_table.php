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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel users (sebagai penulis)
            $table->foreignId('author_id')->constrained('users')->onDelete('cascade');
            
            // Relasi ke tabel issues (nullable karena saat baru disubmit, belum masuk edisi mana pun)
            $table->foreignId('issue_id')->nullable()->constrained('issues')->onDelete('set null');
            
            // Metadata Jurnal
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('abstract');
            $table->string('keywords'); // Bisa dipisahkan dengan koma nanti
            $table->string('file_path'); // Path penyimpanan file PDF manuskrip
            $table->string('doi')->nullable(); // Digital Object Identifier
            
            // Status alur kerja jurnal
            $table->enum('status', [
                'pending', 
                'in_review', 
                'revision_required', 
                'accepted', 
                'rejected', 
                'published'
            ])->default('pending');
            
            // Statistik
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('downloads')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
