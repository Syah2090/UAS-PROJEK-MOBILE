<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->id();                    // Primary Key

            $table->foreignId('krs_id')
                  ->constrained('krs')
                  ->cascadeOnDelete();

            $table->decimal('nilai_akhir', 5, 2);   // Contoh: 85.50
            $table->string('grade', 3);             // A, B+, B, C+, C, D, E
            $table->enum('status', ['Lulus', 'Tidak Lulus']);

            $table->text('keterangan')->nullable();

            $table->timestamps();

            // Index untuk mempercepat query
            $table->index('krs_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('nilai');
    }
};