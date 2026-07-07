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
        Schema::create('ai_summary', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->nullable()->unique()->constrained('dosen')->cascadeOnDelete();
            $table->foreignId('mata_kuliah_id')->nullable()->unique()->constrained('mata_kuliah')->cascadeOnDelete();
            $table->text('ringkasan');
            $table->text('rekomendasi')->nullable();
            $table->integer('total_review')->default(0);
            $table->integer('sentimen_positif')->default(0);
            $table->integer('sentimen_negatif')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_summary');
    }
};
