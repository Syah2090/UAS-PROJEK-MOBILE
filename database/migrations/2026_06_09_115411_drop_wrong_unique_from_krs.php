<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('krs', function (Blueprint $table) {
            // 1. drop foreign key yang menempel di index ini
            $table->dropForeign('krs_kelas_id_foreign');

            // 2. baru bisa drop index-nya
            $table->dropUnique('krs_mahasiswa_id_kelas_id_unique');

            // 3. buat ulang foreign key (pakai index composite yang benar)
            $table->foreign('kelas_id')
                  ->references('id')
                  ->on('kelas')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('krs', function (Blueprint $table) {
            $table->dropForeign(['kelas_id']);
            $table->unique('kelas_id', 'krs_mahasiswa_id_kelas_id_unique');
            $table->foreign('kelas_id')
                  ->references('id')
                  ->on('kelas')
                  ->onDelete('cascade');
        });
    }
};