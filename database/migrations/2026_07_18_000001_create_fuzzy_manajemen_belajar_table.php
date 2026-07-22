<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuzzy_manajemen_belajar', function (Blueprint $table) {
            $table->id();
            $table->string('mahasiswa_nim');
            $table->foreign('mahasiswa_nim')->references('nim')->on('mahasiswa')->onDelete('cascade');
            $table->unsignedTinyInteger('kehadiran');
            $table->unsignedTinyInteger('nilai_tugas');
            $table->unsignedTinyInteger('keaktifan_diskusi');
            $table->decimal('skor_evaluasi', 5, 2)->default(0);
            $table->string('rekomendasi');
            $table->foreignId('dosen_id')->nullable()->constrained('dosen')->nullOnDelete();
            $table->timestamps();

            $table->unique(['mahasiswa_nim']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuzzy_manajemen_belajar');
    }
};
