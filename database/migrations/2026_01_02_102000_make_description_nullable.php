<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Make `description` column nullable to avoid insert errors when description is not provided
        // Use raw SQL to avoid requiring doctrine/dbal for column changes
        DB::statement("ALTER TABLE `news` MODIFY `description` TEXT NULL;");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to NOT NULL (may fail if NULLs exist) — keep as cautionary rollback
        DB::statement("ALTER TABLE `news` MODIFY `description` TEXT NOT NULL;");
    }
};