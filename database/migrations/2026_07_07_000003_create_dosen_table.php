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
        Schema::create('dosen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fakultas_id')->constrained('fakultas')->cascadeOnDelete();
            $table->foreignId('jurusan_id')->constrained('jurusan')->cascadeOnDelete();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->string('foto')->nullable();
            $table->string('gelar')->nullable();
            $table->string('jabatan')->nullable();
            $table->text('biografi')->nullable();
            $table->string('bidang_keahlian')->nullable();
            $table->string('ruang_kerja')->nullable();
            $table->string('jam_konsultasi')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('nomor_hp')->nullable();
            $table->string('website')->nullable();
            $table->text('pengalaman_mengajar')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosen');
    }
};
