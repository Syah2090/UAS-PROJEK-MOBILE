<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();

            // ── Foreign Keys ke Master Table ──────────────────
            $table->unsignedBigInteger('mata_kuliah_id');
            $table->unsignedBigInteger('dosen_id');
            $table->unsignedBigInteger('ruangan_id');

            // ── Data Transaksi ─────────────────────────────────
            $table->string('kode_kelas', 10);
            $table->enum('hari', ['Senin','Selasa','Rabu','Kamis','Jumat']);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->integer('kapasitas');
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->timestamps();

            // ── Foreign Key Constraints ────────────────────────
            $table->foreign('mata_kuliah_id')
                  ->references('id')->on('mata_kuliahs')
                  ->onDelete('cascade');

            $table->foreign('dosen_id')
                  ->references('id')->on('dosen')
                  ->onDelete('cascade');

            $table->foreign('ruangan_id')
                  ->references('id')->on('ruangs')
                  ->onDelete('cascade');

            // ── Unique: kode kelas unik per mata kuliah ────────
            $table->unique(['mata_kuliah_id', 'kode_kelas']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};