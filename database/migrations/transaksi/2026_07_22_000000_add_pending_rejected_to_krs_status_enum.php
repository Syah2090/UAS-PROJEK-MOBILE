<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE krs MODIFY COLUMN status ENUM('Pending', 'Active', 'Inactive', 'Rejected') NOT NULL DEFAULT 'Pending'");
    }

    public function down(): void
    {
        DB::statement("UPDATE krs SET status = 'Inactive' WHERE status IN ('Pending', 'Rejected')");
        DB::statement("ALTER TABLE krs MODIFY COLUMN status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active'");
    }
};
