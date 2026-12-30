<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. FIX EXAMS TABLE ──
        Schema::table('exams', function (Blueprint $table) {
            if (!Schema::hasColumn('exams', 'school_id')) {
                $table->unsignedBigInteger('school_id')->nullable()->after('id');
            }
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

        // ── 2. FIX EXAM_SCHEDULES TABLE ──
        // Add new columns
        Schema::table('exam_schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('exam_schedules', 'section_id')) {
                $table->unsignedBigInteger('section_id')->nullable()->after('class_id');
            }
            if (!Schema::hasColumn('exam_schedules', 'subject')) {
                $table->string('subject')->nullable()->after('section_id');
            }
            if (!Schema::hasColumn('exam_schedules', 'total_marks')) {
                $table->decimal('total_marks', 6, 2)->default(100)->after('end_time');
            }
            if (!Schema::hasColumn('exam_schedules', 'passing_marks')) {
                $table->decimal('passing_marks', 6, 2)->default(33)->after('total_marks');
            }
            if (!Schema::hasColumn('exam_schedules', 'room')) {
                $table->string('room', 50)->nullable()->after('passing_marks');
            }
        });

        // Copy data from old columns to new before dropping
        if (Schema::hasColumn('exam_schedules', 'subject_id') && Schema::hasColumn('exam_schedules', 'subject')) {
            DB::statement("UPDATE exam_schedules SET subject = CAST(subject_id AS CHAR) WHERE subject IS NULL AND subject_id IS NOT NULL");
        }
        if (Schema::hasColumn('exam_schedules', 'full_marks') && Schema::hasColumn('exam_schedules', 'total_marks')) {
            DB::statement("UPDATE exam_schedules SET total_marks = full_marks WHERE full_marks IS NOT NULL");
        }
        if (Schema::hasColumn('exam_schedules', 'pass_marks') && Schema::hasColumn('exam_schedules', 'passing_marks')) {
            DB::statement("UPDATE exam_schedules SET passing_marks = pass_marks WHERE pass_marks IS NOT NULL");
        }

        // Drop old columns and foreign keys
        Schema::table('exam_schedules', function (Blueprint $table) {
            if (Schema::hasColumn('exam_schedules', 'subject_id')) {
                // Drop FK if exists (try-catch for cross-DB compat)
                try { $table->dropForeign(['subject_id']); } catch (\Exception $e) {}
                $table->dropColumn('subject_id');
            }
            if (Schema::hasColumn('exam_schedules', 'full_marks')) {
                $table->dropColumn('full_marks');
            }
            if (Schema::hasColumn('exam_schedules', 'pass_marks')) {
                $table->dropColumn('pass_marks');
            }
        });

        // Make start_time and end_time nullable
        Schema::table('exam_schedules', function (Blueprint $table) {
            $table->time('start_time')->nullable()->change();
            $table->time('end_time')->nullable()->change();
        });

        // ── 3. FIX TIMETABLES TABLE ──
        Schema::table('timetables', function (Blueprint $table) {
            if (!Schema::hasColumn('timetables', 'school_id')) {
                $table->unsignedBigInteger('school_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('timetables', 'subject')) {
                $table->string('subject', 100)->nullable()->after('end_time');
            }
            if (!Schema::hasColumn('timetables', 'teacher_id')) {
                $table->unsignedBigInteger('teacher_id')->nullable()->after('subject');
            }
            if (!Schema::hasColumn('timetables', 'room')) {
                $table->string('room', 50)->nullable()->after('teacher_id');
            }
        });

        // Copy data from old columns
        if (Schema::hasColumn('timetables', 'subject_id') && Schema::hasColumn('timetables', 'subject')) {
            DB::statement("UPDATE timetables SET subject = CAST(subject_id AS CHAR) WHERE subject IS NULL AND subject_id IS NOT NULL");
        }
        if (Schema::hasColumn('timetables', 'staff_id') && Schema::hasColumn('timetables', 'teacher_id')) {
            DB::statement("UPDATE timetables SET teacher_id = staff_id WHERE teacher_id IS NULL AND staff_id IS NOT NULL");
        }

        // Drop old columns
        Schema::table('timetables', function (Blueprint $table) {
            if (Schema::hasColumn('timetables', 'subject_id')) {
                try { $table->dropForeign(['subject_id']); } catch (\Exception $e) {}
                $table->dropColumn('subject_id');
            }
            if (Schema::hasColumn('timetables', 'staff_id')) {
                try { $table->dropForeign(['staff_id']); } catch (\Exception $e) {}
                $table->dropColumn('staff_id');
            }
        });

        // Make section_id nullable
        if (Schema::hasColumn('timetables', 'section_id')) {
            Schema::table('timetables', function (Blueprint $table) {
                $table->unsignedBigInteger('section_id')->nullable()->change();
            });
        }

        // ── 4. DROP OLD MARKS TABLE (replaced by exam_marks) ──
        Schema::dropIfExists('marks');

        // ── 5. CREATE NEW TABLES IF NOT EXIST ──

        if (!Schema::hasTable('exam_marks')) {
            Schema::create('exam_marks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('exam_schedule_id');
                $table->unsignedBigInteger('student_id');
                $table->decimal('marks_obtained', 6, 2)->nullable();
                $table->boolean('is_absent')->default(false);
                $table->text('remarks')->nullable();
                $table->unsignedBigInteger('entered_by')->nullable();
                $table->timestamps();
                $table->unique(['exam_schedule_id', 'student_id']);
                $table->foreign('exam_schedule_id')->references('id')->on('exam_schedules')->onDelete('cascade');
                $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('exam_results')) {
            Schema::create('exam_results', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('exam_id');
                $table->unsignedBigInteger('student_id');
                $table->decimal('total_marks', 8, 2)->default(0);
                $table->decimal('obtained_marks', 8, 2)->default(0);
                $table->decimal('percentage', 5, 2)->default(0);
                $table->string('grade', 5)->nullable();
                $table->integer('rank')->nullable();
                $table->string('result', 10)->default('pending');
                $table->text('remarks')->nullable();
                $table->timestamps();
                $table->unique(['exam_id', 'student_id']);
                $table->foreign('exam_id')->references('id')->on('exams')->onDelete('cascade');
                $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('grade_rules')) {
            Schema::create('grade_rules', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id');
                $table->string('grade', 5);
                $table->decimal('min_percentage', 5, 2);
                $table->decimal('max_percentage', 5, 2);
                $table->string('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });

            // Seed default grade rules for existing schools
            $schools = DB::table('schools')->pluck('id');
            $grades = [
                ['grade' => 'A+', 'min' => 90, 'max' => 100, 'desc' => 'Outstanding', 'sort' => 1],
                ['grade' => 'A',  'min' => 80, 'max' => 89.99, 'desc' => 'Excellent', 'sort' => 2],
                ['grade' => 'B+', 'min' => 70, 'max' => 79.99, 'desc' => 'Very Good', 'sort' => 3],
                ['grade' => 'B',  'min' => 60, 'max' => 69.99, 'desc' => 'Good', 'sort' => 4],
                ['grade' => 'C+', 'min' => 50, 'max' => 59.99, 'desc' => 'Above Average', 'sort' => 5],
                ['grade' => 'C',  'min' => 40, 'max' => 49.99, 'desc' => 'Average', 'sort' => 6],
                ['grade' => 'D',  'min' => 33, 'max' => 39.99, 'desc' => 'Below Average', 'sort' => 7],
                ['grade' => 'F',  'min' => 0,  'max' => 32.99, 'desc' => 'Fail', 'sort' => 8],
            ];
            foreach ($schools as $schoolId) {
                foreach ($grades as $g) {
                    DB::table('grade_rules')->insert([
                        'school_id' => $schoolId, 'grade' => $g['grade'],
                        'min_percentage' => $g['min'], 'max_percentage' => $g['max'],
                        'description' => $g['desc'], 'sort_order' => $g['sort'],
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }
        }

        if (!Schema::hasTable('question_bank')) {
            Schema::create('question_bank', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id');
                $table->unsignedBigInteger('class_id');
                $table->string('subject', 100);
                $table->string('chapter')->nullable();
                $table->text('question_text');
                $table->string('question_type', 30)->default('short');
                $table->text('option_a')->nullable();
                $table->text('option_b')->nullable();
                $table->text('option_c')->nullable();
                $table->text('option_d')->nullable();
                $table->string('correct_answer', 5)->nullable();
                $table->decimal('marks', 4, 1)->default(1);
                $table->string('difficulty', 15)->default('medium');
                $table->string('taxonomy', 30)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->index(['school_id', 'class_id', 'subject']);
            });
        }

        if (!Schema::hasTable('papers')) {
            Schema::create('papers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id');
                $table->unsignedBigInteger('exam_id')->nullable();
                $table->unsignedBigInteger('class_id');
                $table->string('subject', 100);
                $table->string('title');
                $table->decimal('total_marks', 6, 2)->default(100);
                $table->integer('duration_minutes')->default(180);
                $table->text('instructions')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->foreign('exam_id')->references('id')->on('exams')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('paper_questions')) {
            Schema::create('paper_questions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('paper_id');
                $table->unsignedBigInteger('question_id');
                $table->integer('question_no')->default(0);
                $table->decimal('marks', 4, 1)->nullable();
                $table->timestamps();
                $table->unique(['paper_id', 'question_id']);
                $table->foreign('paper_id')->references('id')->on('papers')->onDelete('cascade');
                $table->foreign('question_id')->references('id')->on('question_bank')->onDelete('cascade');
            });
        } else {
            // Fix column names if table exists with wrong names
            if (Schema::hasColumn('paper_questions', 'question_order')) {
                Schema::table('paper_questions', function (Blueprint $table) {
                    $table->renameColumn('question_order', 'question_no');
                });
            }
            if (Schema::hasColumn('paper_questions', 'marks_allotted')) {
                Schema::table('paper_questions', function (Blueprint $table) {
                    $table->renameColumn('marks_allotted', 'marks');
                });
            }
        }

        // ── 6. ADD PERMISSIONS for new modules ──
        $schools = DB::table('schools')->pluck('id');
        $newModules = ['timetable', 'question_bank', 'papers'];
        $roles = ['admin', 'teacher', 'student'];

        foreach ($schools as $schoolId) {
            foreach ($roles as $role) {
                foreach ($newModules as $module) {
                    $exists = DB::table('role_permissions')
                        ->where('school_id', $schoolId)
                        ->where('role', $role)
                        ->where('module', $module)
                        ->exists();

                    if (!$exists) {
                        DB::table('role_permissions')->insert([
                            'school_id' => $schoolId,
                            'role' => $role,
                            'module' => $module,
                            'can_view' => true,
                            'can_create' => !in_array($role, ['student']),
                            'can_edit' => !in_array($role, ['student']),
                            'can_delete' => !in_array($role, ['student', 'teacher']),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            // Teacher can create questions but not papers
            DB::table('role_permissions')
                ->where('school_id', $schoolId)->where('role', 'teacher')->where('module', 'question_bank')
                ->update(['can_create' => true]);

            DB::table('role_permissions')
                ->where('school_id', $schoolId)->where('role', 'teacher')->where('module', 'papers')
                ->update(['can_create' => false]);

            // Students: view-only on timetable
            DB::table('role_permissions')
                ->where('school_id', $schoolId)->where('role', 'student')->where('module', 'timetable')
                ->update(['can_create' => false, 'can_edit' => false, 'can_delete' => false]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('paper_questions');
        Schema::dropIfExists('papers');
        Schema::dropIfExists('question_bank');
        Schema::dropIfExists('grade_rules');
        Schema::dropIfExists('exam_results');
        Schema::dropIfExists('exam_marks');

        // Note: reversing column renames on exams/exam_schedules/timetables
        // is complex and rarely needed. The old columns are gone.
    }
};
