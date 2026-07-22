<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelayakan', function (Blueprint $table) {
            $table->id();
            $table->string('mahasiswa_nim');
            $table->foreign('mahasiswa_nim')->references('nim')->on('mahasiswa')->onDelete('cascade');
            $table->unsignedTinyInteger('semester');
            $table->decimal('ipk', 4, 2)->default(0);
            $table->unsignedSmallInteger('total_sks')->default(0);
            $table->unsignedSmallInteger('sks_lulus')->default(0);
            $table->unsignedTinyInteger('sks_pct')->default(0);
            $table->unsignedSmallInteger('tidak_lulus')->default(0);
            $table->enum('keputusan', ['Lulus', 'Tidak_Lulus'])->nullable();
            $table->foreignId('dosen_id')->nullable()->constrained('dosen')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();

            $table->unique(['mahasiswa_nim', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelayakan');
    }
};
