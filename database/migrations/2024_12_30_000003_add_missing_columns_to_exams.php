<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            if (!Schema::hasColumn('exams', 'exam_type')) {
                $table->string('exam_type')->default('term')->after('name');
            }
            if (!Schema::hasColumn('exams', 'status')) {
                $table->string('status')->default('upcoming')->after('end_date');
            }
            if (!Schema::hasColumn('exams', 'description')) {
                $table->text('description')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn(['exam_type', 'status', 'description']);
        });
    }
};
