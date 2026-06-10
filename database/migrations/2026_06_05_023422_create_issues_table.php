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
        Schema::create('issues', function (Blueprint $table) {
            $table->id();
            $table->integer('volume'); // Contoh: Volume 1
            $table->integer('number'); // Contoh: No. 2
            $table->year('year');      // Tahun terbit, contoh: 2026
            $table->string('cover_image')->nullable(); // Path untuk gambar sampul edisi
            $table->boolean('is_published')->default(false); // Status rilis publik
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
