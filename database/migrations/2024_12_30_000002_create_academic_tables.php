<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── TIMETABLE ──
        Schema::create('timetables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('section_id')->nullable();
            $table->unsignedBigInteger('academic_session_id')->nullable();
            $table->string('day', 15); // Monday-Saturday
            $table->integer('period_no');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('subject');
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->string('room', 50)->nullable();
            $table->timestamps();

            $table->index(['school_id', 'class_id', 'section_id']);
            $table->index(['teacher_id']);
        });

        // ── EXAMS ──
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('academic_session_id')->nullable();
            $table->string('name'); // Half Yearly, Final, Unit Test 1
            $table->string('exam_type', 30)->default('unit_test'); // unit_test, half_yearly, annual
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('status', 20)->default('upcoming'); // upcoming, ongoing, completed
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'academic_session_id']);
        });

        // ── EXAM SCHEDULES (subject-wise per class) ──
        Schema::create('exam_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('section_id')->nullable();
            $table->string('subject');
            $table->date('exam_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->decimal('total_marks', 6, 2)->default(100);
            $table->decimal('passing_marks', 6, 2)->default(33);
            $table->string('room', 50)->nullable();
            $table->timestamps();

            $table->index(['exam_id', 'class_id']);
            $table->foreign('exam_id')->references('id')->on('exams')->onDelete('cascade');
        });

        // ── EXAM MARKS (per student per subject) ──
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

        // ── EXAM RESULTS (calculated per student per exam) ──
        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->unsignedBigInteger('student_id');
            $table->decimal('total_marks', 8, 2)->default(0);
            $table->decimal('obtained_marks', 8, 2)->default(0);
            $table->decimal('percentage', 5, 2)->default(0);
            $table->string('grade', 5)->nullable();
            $table->integer('rank')->nullable();
            $table->string('result', 10)->default('pending'); // pass, fail, pending
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->unique(['exam_id', 'student_id']);
            $table->foreign('exam_id')->references('id')->on('exams')->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
        });

        // ── GRADE RULES (per school) ──
        Schema::create('grade_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->string('grade', 5); // A+, A, B+, B, C, D, F
            $table->decimal('min_percentage', 5, 2);
            $table->decimal('max_percentage', 5, 2);
            $table->string('description', 50)->nullable(); // Outstanding, Excellent, etc.
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('school_id');
        });

        // ── QUESTION BANK ──
        Schema::create('question_bank', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('class_id');
            $table->string('subject');
            $table->string('chapter')->nullable();
            $table->text('question_text');
            $table->string('question_type', 20); // mcq, short, long, fill_blank, true_false
            $table->text('option_a')->nullable();
            $table->text('option_b')->nullable();
            $table->text('option_c')->nullable();
            $table->text('option_d')->nullable();
            $table->text('correct_answer')->nullable();
            $table->decimal('marks', 5, 2)->default(1);
            $table->string('difficulty', 10)->default('medium'); // easy, medium, hard
            $table->string('taxonomy', 20)->nullable(); // remember, understand, apply, analyze
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'class_id', 'subject']);
            $table->index(['question_type', 'difficulty']);
        });

        // ── PAPERS ──
        Schema::create('papers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('exam_id')->nullable();
            $table->unsignedBigInteger('class_id');
            $table->string('subject');
            $table->string('title');
            $table->decimal('total_marks', 6, 2)->default(100);
            $table->integer('duration_minutes')->default(180);
            $table->text('instructions')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'class_id']);
        });

        // ── PAPER QUESTIONS ──
        Schema::create('paper_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('paper_id');
            $table->unsignedBigInteger('question_id');
            $table->integer('question_no')->default(1);
            $table->decimal('marks', 5, 2)->default(1);
            $table->timestamps();

            $table->foreign('paper_id')->references('id')->on('papers')->onDelete('cascade');
            $table->foreign('question_id')->references('id')->on('question_bank')->onDelete('cascade');
        });

        // ── SEED DEFAULT GRADE RULES for existing schools ──
        $schools = \DB::table('schools')->pluck('id');
        $defaultGrades = [
            ['grade' => 'A+', 'min_percentage' => 90, 'max_percentage' => 100, 'description' => 'Outstanding', 'sort_order' => 1],
            ['grade' => 'A',  'min_percentage' => 80, 'max_percentage' => 89.99, 'description' => 'Excellent', 'sort_order' => 2],
            ['grade' => 'B+', 'min_percentage' => 70, 'max_percentage' => 79.99, 'description' => 'Very Good', 'sort_order' => 3],
            ['grade' => 'B',  'min_percentage' => 60, 'max_percentage' => 69.99, 'description' => 'Good', 'sort_order' => 4],
            ['grade' => 'C',  'min_percentage' => 50, 'max_percentage' => 59.99, 'description' => 'Average', 'sort_order' => 5],
            ['grade' => 'D',  'min_percentage' => 33, 'max_percentage' => 49.99, 'description' => 'Below Average', 'sort_order' => 6],
            ['grade' => 'F',  'min_percentage' => 0,  'max_percentage' => 32.99, 'description' => 'Fail', 'sort_order' => 7],
        ];

        foreach ($schools as $schoolId) {
            foreach ($defaultGrades as $g) {
                \DB::table('grade_rules')->insert(array_merge($g, [
                    'school_id' => $schoolId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }

        // ── SEED PERMISSIONS for new modules ──
        $newModules = ['timetable', 'question_bank', 'papers'];
        $roleDefaults = [
            'admin'      => ['can_view' => true, 'can_create' => true, 'can_edit' => true, 'can_delete' => true],
            'manager'    => ['can_view' => true, 'can_create' => true, 'can_edit' => true, 'can_delete' => false],
            'teacher'    => ['can_view' => true, 'can_create' => false, 'can_edit' => false, 'can_delete' => false],
            'accountant' => ['can_view' => false, 'can_create' => false, 'can_edit' => false, 'can_delete' => false],
            'student'    => ['can_view' => true, 'can_create' => false, 'can_edit' => false, 'can_delete' => false],
        ];

        // Teacher can add questions
        $teacherOverrides = [
            'question_bank' => ['can_view' => true, 'can_create' => true, 'can_edit' => true, 'can_delete' => false],
        ];

        // Papers: only admin can create
        $paperOverrides = [
            'teacher' => ['can_view' => true, 'can_create' => false, 'can_edit' => false, 'can_delete' => false],
            'student' => ['can_view' => false, 'can_create' => false, 'can_edit' => false, 'can_delete' => false],
        ];

        foreach ($schools as $schoolId) {
            foreach ($newModules as $module) {
                foreach ($roleDefaults as $role => $perms) {
                    $p = $perms;
                    if ($module === 'question_bank' && $role === 'teacher') $p = $teacherOverrides['question_bank'];
                    if ($module === 'papers' && isset($paperOverrides[$role])) $p = $paperOverrides[$role];

                    \DB::table('role_permissions')->insert(array_merge($p, [
                        'school_id' => $schoolId,
                        'role' => $role,
                        'module' => $module,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]));
                }
            }

            // Exams module already exists in role_permissions, but add timetable view for students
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
        Schema::dropIfExists('exam_schedules');
        Schema::dropIfExists('exams');
        Schema::dropIfExists('timetables');
    }
};
