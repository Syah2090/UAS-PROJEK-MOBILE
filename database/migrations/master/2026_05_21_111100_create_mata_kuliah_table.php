<?php
// database/migrations/xxxx_xx_xx_create_mata_kuliahs_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('mata_kuliahs', function (Blueprint $table) {
        $table->id();
        $table->string('kode_mk')->unique();
        $table->string('nama_mk');
        $table->integer('sks');
        $table->integer('semester');
        $table->foreignId('program_studi_id')->constrained('program_studi')->onDelete('restrict');
        $table->enum('tipe', ['Wajib', 'Pilihan']);
        $table->enum('status', ['Active', 'Inactive'])->default('Active');
        $table->text('deskripsi')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('mata_kuliahs');
    }
};