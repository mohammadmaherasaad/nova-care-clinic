<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('pending','confirmed','cancelled','completed','no_show','checked_in','pending_reassignment') NOT NULL DEFAULT 'pending'");
        // Store reassignment context: original doctor id, reason
        // Check and add columns only if they don't exist (MySQL compatible)
        $cols = DB::select("SHOW COLUMNS FROM appointments LIKE 'reassigned_from_doctor_id'");
        if (empty($cols)) {
            DB::statement("ALTER TABLE appointments ADD COLUMN reassigned_from_doctor_id BIGINT UNSIGNED NULL");
        }
        $cols2 = DB::select("SHOW COLUMNS FROM appointments LIKE 'reassignment_reason'");
        if (empty($cols2)) {
            DB::statement("ALTER TABLE appointments ADD COLUMN reassignment_reason TEXT NULL");
        }
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('pending','confirmed','cancelled','completed','no_show','checked_in') NOT NULL DEFAULT 'pending'");
    }
};
