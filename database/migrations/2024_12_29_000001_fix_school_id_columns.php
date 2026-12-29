<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add school_id to staff if missing
        if (Schema::hasTable('staff') && !Schema::hasColumn('staff', 'school_id')) {
            Schema::table('staff', function (Blueprint $table) {
                $table->unsignedBigInteger('school_id')->nullable()->after('id');
            });
        }

        // Add school_id to classes if missing
        if (Schema::hasTable('classes') && !Schema::hasColumn('classes', 'school_id')) {
            Schema::table('classes', function (Blueprint $table) {
                $table->unsignedBigInteger('school_id')->nullable()->after('id');
            });
        }

        // Add school_id to notices if missing
        if (Schema::hasTable('notices') && !Schema::hasColumn('notices', 'school_id')) {
            Schema::table('notices', function (Blueprint $table) {
                $table->unsignedBigInteger('school_id')->nullable()->after('id');
            });
        }

        // Add school_id to attendances if missing
        if (Schema::hasTable('attendances') && !Schema::hasColumn('attendances', 'school_id')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->unsignedBigInteger('school_id')->nullable()->after('id');
            });
        }

        // Add school_id to academic_sessions if missing
        if (Schema::hasTable('academic_sessions') && !Schema::hasColumn('academic_sessions', 'school_id')) {
            Schema::table('academic_sessions', function (Blueprint $table) {
                $table->unsignedBigInteger('school_id')->nullable()->after('id');
            });
        }

        // Add school_id to exams if missing
        if (Schema::hasTable('exams') && !Schema::hasColumn('exams', 'school_id')) {
            Schema::table('exams', function (Blueprint $table) {
                $table->unsignedBigInteger('school_id')->nullable()->after('id');
            });
        }

        // Drop unique constraint on employee_id and make it non-unique
        if (Schema::hasTable('staff')) {
            try {
                Schema::table('staff', function (Blueprint $table) {
                    $table->dropUnique('staff_employee_id_unique');
                });
            } catch (\Exception $e) {
                // Constraint may not exist
            }
        }

        // Set school_id=1 for existing records that have null school_id
        if (Schema::hasTable('staff') && Schema::hasColumn('staff', 'school_id')) {
            \DB::table('staff')->whereNull('school_id')->update(['school_id' => 1]);
        }
        if (Schema::hasTable('classes') && Schema::hasColumn('classes', 'school_id')) {
            \DB::table('classes')->whereNull('school_id')->update(['school_id' => 1]);
        }
        if (Schema::hasTable('notices') && Schema::hasColumn('notices', 'school_id')) {
            \DB::table('notices')->whereNull('school_id')->update(['school_id' => 1]);
        }
        if (Schema::hasTable('attendances') && Schema::hasColumn('attendances', 'school_id')) {
            \DB::table('attendances')->whereNull('school_id')->update(['school_id' => 1]);
        }
        if (Schema::hasTable('academic_sessions') && Schema::hasColumn('academic_sessions', 'school_id')) {
            \DB::table('academic_sessions')->whereNull('school_id')->update(['school_id' => 1]);
        }
        if (Schema::hasTable('exams') && Schema::hasColumn('exams', 'school_id')) {
            \DB::table('exams')->whereNull('school_id')->update(['school_id' => 1]);
        }
    }

    public function down(): void {}
};
