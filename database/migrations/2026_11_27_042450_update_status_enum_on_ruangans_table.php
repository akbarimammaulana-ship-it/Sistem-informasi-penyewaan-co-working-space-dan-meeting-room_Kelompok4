<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE ruangans
            DROP CONSTRAINT IF EXISTS ruangans_status_check
        ");

        DB::statement("
            ALTER TABLE ruangans
            ALTER COLUMN status TYPE VARCHAR(30)
            USING status::text
        ");

        DB::statement("
            ALTER TABLE ruangans
            ALTER COLUMN status SET DEFAULT 'tersedia'
        ");

        DB::statement("
            ALTER TABLE ruangans
            ALTER COLUMN status SET NOT NULL
        ");

        DB::statement("
            ALTER TABLE ruangans
            ADD CONSTRAINT ruangans_status_check
            CHECK (status IN ('tersedia', 'digunakan', 'maintenance'))
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE ruangans
            DROP CONSTRAINT IF EXISTS ruangans_status_check
        ");

        DB::statement("
            UPDATE ruangans
            SET status = 'tersedia'
            WHERE status = 'digunakan'
        ");

        DB::statement("
            ALTER TABLE ruangans
            ALTER COLUMN status SET DEFAULT 'tersedia'
        ");

        DB::statement("
            ALTER TABLE ruangans
            ADD CONSTRAINT ruangans_status_check
            CHECK (status IN ('tersedia', 'maintenance'))
        ");
    }
};
