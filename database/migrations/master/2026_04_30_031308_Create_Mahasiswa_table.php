<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {

            // Hapus kolom lama yang tidak dipakai
            $table->dropColumn([
                'nama_lengkap',
                'nama_panggilan',
                'jenis_kelamin',
                'tempat_lahir',
                'tanggal_lahir',
                'no_telepon',
                'email',
                'agama',
                'alamat',
                'kota',
                'provinsi',
                'kode_pos',
                'program_studi',
                'fakultas',
            ]);

            // Tambah kolom baru
            $table->foreignId('user_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('users')
                  ->nullOnDelete();

            $table->string('nama')->after('nim');

            $table->foreignId('program_studi_id')
                  ->after('nama')
                  ->constrained('program_studi')
                  ->cascadeOnDelete();

            $table->year('angkatan')->after('program_studi_id');

            // Ubah enum status sesuai spesifikasi baru
            $table->enum('status', ['Aktif', 'Cuti', 'Lulus'])
                  ->default('Aktif')
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {

            $table->dropForeign(['user_id']);
            $table->dropForeign(['program_studi_id']);

            $table->dropColumn([
                'user_id',
                'nama',
                'program_studi_id',
                'angkatan',
            ]);

            // Kembalikan kolom lama
            $table->string('nama_lengkap');
            $table->string('nama_panggilan')->nullable();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('no_telepon', 15)->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('agama')->nullable();
            $table->string('alamat');
            $table->string('kota');
            $table->string('provinsi');
            $table->string('kode_pos', 10)->nullable();
            $table->string('program_studi');
            $table->string('fakultas');

            $table->enum('status', ['aktif', 'cuti', 'lulus', 'drop_out'])
                  ->default('aktif')
                  ->change();
        });
    }
};