<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Remove duplicate ratings — keep only the latest per patient-doctor pair
        DB::statement('
            DELETE dr1 FROM doctor_ratings dr1
            INNER JOIN doctor_ratings dr2
            WHERE dr1.patient_id = dr2.patient_id
              AND dr1.doctor_id  = dr2.doctor_id
              AND dr1.id < dr2.id
        ');

        Schema::table('doctor_ratings', function (Blueprint $table) {
            $table->dropForeign(['appointment_id']);
            $table->dropUnique(['appointment_id']);
            $table->foreignId('appointment_id')->nullable()->change()->constrained()->nullOnDelete();
            $table->unique(['patient_id', 'doctor_id']);
        });
    }

    public function down(): void
    {
        Schema::table('doctor_ratings', function (Blueprint $table) {
            $table->dropUnique(['patient_id', 'doctor_id']);
            $table->dropForeign(['appointment_id']);
            $table->foreignId('appointment_id')->change()->constrained()->cascadeOnDelete();
            $table->unique(['appointment_id']);
        });
    }
};
