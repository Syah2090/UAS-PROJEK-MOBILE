<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('krs', function (Blueprint $table) {
            $table->id();

            $table->string('mahasiswa_nim');
            $table->foreign('mahasiswa_nim')
                  ->references('nim')->on('mahasiswa')
                  ->cascadeOnDelete();

            $table->foreignId('kelas_id')
                  ->constrained('kelas')
                  ->cascadeOnDelete();

            $table->date('tgl_daftar')->nullable();

            $table->enum('status', ['Active', 'Inactive'])
                  ->default('Active');

            $table->timestamps();

            $table->unique(['mahasiswa_nim', 'kelas_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('krs');
    }
};
