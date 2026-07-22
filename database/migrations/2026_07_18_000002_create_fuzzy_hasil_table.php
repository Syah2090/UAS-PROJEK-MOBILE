<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuzzy_hasil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fuzzy_manajemen_belajar_id')->constrained('fuzzy_manajemen_belajar')->cascadeOnDelete();
            $table->string('mahasiswa_nim');
            $table->foreign('mahasiswa_nim')->references('nim')->on('mahasiswa')->cascadeOnDelete();
            $table->json('variabel_input');
            $table->json('nilai_fuzzy');
            $table->decimal('hasil_defuzzifikasi', 5, 2);
            $table->timestamps();

            $table->index('mahasiswa_nim');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuzzy_hasil');
    }
};
