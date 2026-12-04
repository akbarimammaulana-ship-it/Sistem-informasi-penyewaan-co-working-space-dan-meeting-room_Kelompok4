<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE ruangans MODIFY COLUMN status ENUM('tersedia', 'digunakan', 'maintenance') NOT NULL DEFAULT 'tersedia'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE ruangans MODIFY COLUMN status ENUM('tersedia', 'maintenance') NOT NULL DEFAULT 'tersedia'");
    }
};