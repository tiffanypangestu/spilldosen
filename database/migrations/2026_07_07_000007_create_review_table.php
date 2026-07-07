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
        Schema::create('review', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('dosen_id')->constrained('dosen')->cascadeOnDelete();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliah')->cascadeOnDelete();
            $table->string('semester');
            $table->string('tahun_ajaran');
            
            // Ratings (penilaian)
            $table->tinyInteger('kualitas_mengajar');
            $table->tinyInteger('tingkat_kesulitan');
            $table->tinyInteger('beban_tugas');
            $table->tinyInteger('absensi');
            $table->tinyInteger('komunikasi');
            $table->string('penilaian_nilai')->nullable();
            $table->tinyInteger('tingkat_kesulitan_ujian');
            $table->tinyInteger('keramahan');
            $table->boolean('rekomendasi')->default(false);
            
            // Content
            $table->string('judul');
            $table->text('isi_review');
            $table->text('kelebihan')->nullable();
            $table->text('kekurangan')->nullable();
            $table->text('tips')->nullable();
            
            // Others
            $table->boolean('anonim')->default(false);
            $table->string('status')->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('review');
    }
};
