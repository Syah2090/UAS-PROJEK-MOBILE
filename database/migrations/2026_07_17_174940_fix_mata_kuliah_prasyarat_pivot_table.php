<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::statement('DROP TABLE IF EXISTS `mata_kuliah_prasyarat`');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        Schema::create('mata_kuliah_prasyarat', function ($table) {
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliahs')->onDelete('cascade');
            $table->foreignId('prasyarat_id')->constrained('mata_kuliahs')->onDelete('cascade');
            $table->primary(['mata_kuliah_id', 'prasyarat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_kuliah_prasyarat');
    }
};
