<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        // 1. Drop FK from fuzzy_hasil that references fuzzy_manajemen_belajar
        $fks = DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'fuzzy_hasil' AND REFERENCED_TABLE_NAME = 'fuzzy_manajemen_belajar'");
        foreach ($fks as $fk) {
            DB::statement("ALTER TABLE fuzzy_hasil DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
        }

        // 2. Drop old unique index
        DB::statement('ALTER TABLE fuzzy_manajemen_belajar DROP INDEX fuzzy_manajemen_belajar_mahasiswa_nim_unique');

        // 3. Add semester column
        Schema::table('fuzzy_manajemen_belajar', function (Blueprint $table) {
            $table->unsignedTinyInteger('semester')->after('mahasiswa_nim');
        });

        // 4. Create new composite unique index
        Schema::table('fuzzy_manajemen_belajar', function (Blueprint $table) {
            $table->unique(['mahasiswa_nim', 'semester']);
        });

        // 5. Recreate FK on fuzzy_hasil
        Schema::table('fuzzy_hasil', function (Blueprint $table) {
            $table->foreign('fuzzy_manajemen_belajar_id')->constrained('fuzzy_manajemen_belajar')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('fuzzy_manajemen_belajar', function (Blueprint $table) {
            $table->dropColumn('semester');
        });
    }
};
