<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumpulan_tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')
                  ->constrained('tugas')
                  ->cascadeOnDelete();
            $table->string('mahasiswa_nim');
            $table->foreign('mahasiswa_nim')
                  ->references('nim')->on('mahasiswa')
                  ->cascadeOnDelete();
            $table->string('file_tugas')->nullable();
            $table->datetime('tgl_kumpul');
            $table->decimal('nilai', 5, 2)->nullable();
            $table->enum('status', ['Tepat_waktu', 'Terlambat']);
            $table->timestamps();

            $table->unique(['tugas_id', 'mahasiswa_nim']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumpulan_tugas');
    }
};
