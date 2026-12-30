<?php
namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\ExamMark;
use App\Models\ExamResult;
use App\Models\GradeRule;
use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarksController extends Controller
{
    // ── MARKS ENTRY PAGE ──
    public function index(Request $request)
    {
        $schoolId = session('school_id');
        $exams = Exam::where('school_id', $schoolId)->orderByDesc('created_at')->get();
        $classes = ClassModel::where('school_id', $schoolId)->orderBy('sort_order')->get();

        $students = collect();
        $schedule = null;

        if ($request->filled('exam_id') && $request->filled('class_id') && $request->filled('subject')) {
            $schedule = ExamSchedule::where('exam_id', $request->exam_id)
                ->where('class_id', $request->class_id)
                ->where('subject', $request->subject)
                ->first();

            if ($schedule) {
                $students = Student::where('school_id', $schoolId)
                    ->where('class_id', $request->class_id)
                    ->where('status', 'active')
                    ->orderBy('name')
                    ->get();

                // Load existing marks
                $existingMarks = ExamMark::where('exam_schedule_id', $schedule->id)
                    ->pluck('marks_obtained', 'student_id')
                    ->toArray();
                $absentMarks = ExamMark::where('exam_schedule_id', $schedule->id)
                    ->where('is_absent', true)
                    ->pluck('student_id')
                    ->toArray();

                foreach ($students as $s) {
                    $s->existing_marks = $existingMarks[$s->id] ?? null;
                    $s->is_absent = in_array($s->id, $absentMarks);
                }
            }
        }

        // Get subjects for selected exam+class
        $subjects = [];
        if ($request->filled('exam_id') && $request->filled('class_id')) {
            $subjects = ExamSchedule::where('exam_id', $request->exam_id)
                ->where('class_id', $request->class_id)
                ->pluck('subject')
                ->toArray();
        }

        return view('marks.index', compact('exams', 'classes', 'students', 'schedule', 'subjects'));
    }

    // ── SAVE MARKS (BULK) ──
    public function store(Request $request)
    {
        $request->validate([
            'exam_schedule_id' => 'required|exists:exam_schedules,id',
            'marks' => 'required|array',
        ]);

        $schedule = ExamSchedule::findOrFail($request->exam_schedule_id);
        $exam = $schedule->exam;
        if ($exam->school_id != session('school_id')) abort(403);

        $count = 0;
        foreach ($request->marks as $studentId => $data) {
            $isAbsent = isset($data['absent']);
            $marksObtained = $isAbsent ? null : ($data['value'] ?? null);

            // Validate marks don't exceed total
            if (!$isAbsent && $marksObtained !== null && $marksObtained > $schedule->total_marks) {
                continue;
            }

            ExamMark::updateOrCreate(
                ['exam_schedule_id' => $schedule->id, 'student_id' => $studentId],
                [
                    'marks_obtained' => $marksObtained,
                    'is_absent' => $isAbsent,
                    'entered_by' => auth()->id(),
                ]
            );
            $count++;
        }

        return redirect()->back()->with('success', "Marks saved for {$count} students!");
    }

    // ── CALCULATE RESULTS ──
    public function calculateResults(Exam $exam)
    {
        if ($exam->school_id != session('school_id')) abort(403);
        $schoolId = session('school_id');

        $schedules = ExamSchedule::where('exam_id', $exam->id)->get();
        if ($schedules->isEmpty()) {
            return redirect()->back()->with('error', 'No schedules found for this exam.');
        }

        // Get all students who have marks in this exam
        $studentIds = ExamMark::whereIn('exam_schedule_id', $schedules->pluck('id'))
            ->pluck('student_id')
            ->unique();

        $count = 0;
        foreach ($studentIds as $studentId) {
            $totalMarks = 0;
            $obtainedMarks = 0;
            $allPassed = true;

            foreach ($schedules as $schedule) {
                $mark = ExamMark::where('exam_schedule_id', $schedule->id)
                    ->where('student_id', $studentId)
                    ->first();

                $totalMarks += $schedule->total_marks;

                if ($mark && !$mark->is_absent) {
                    $obtainedMarks += $mark->marks_obtained ?? 0;
                    if (($mark->marks_obtained ?? 0) < $schedule->passing_marks) {
                        $allPassed = false;
                    }
                } else {
                    $allPassed = false; // absent = fail
                }
            }

            $percentage = $totalMarks > 0 ? round(($obtainedMarks / $totalMarks) * 100, 2) : 0;
            $grade = GradeRule::getGrade($schoolId, $percentage) ?? '-';

            ExamResult::updateOrCreate(
                ['exam_id' => $exam->id, 'student_id' => $studentId],
                [
                    'total_marks' => $totalMarks,
                    'obtained_marks' => $obtainedMarks,
                    'percentage' => $percentage,
                    'grade' => $grade,
                    'result' => $allPassed ? 'pass' : 'fail',
                ]
            );
            $count++;
        }

        // Calculate ranks
        $results = ExamResult::where('exam_id', $exam->id)->orderByDesc('obtained_marks')->get();
        $rank = 1;
        foreach ($results as $r) {
            $r->update(['rank' => $rank++]);
        }

        return redirect()->back()->with('success', "Results calculated for {$count} students!");
    }

    // ── VIEW RESULTS ──
    public function results(Request $request)
    {
        $schoolId = session('school_id');
        $user = auth()->user();
        $role = $user->role;
        $isStudent = in_array($role, ['student', 'parent']);

        $exams = Exam::where('school_id', $schoolId)->orderByDesc('created_at')->get();

        // Students see only their own class
        if ($isStudent) {
            $student = Student::where('school_id', $schoolId)
                ->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhere('admission_no', $user->email)
                      ->orWhere('phone', $user->email);
                })->first();

            $classes = $student
                ? ClassModel::where('id', $student->class_id)->get()
                : collect();
        } else {
            $classes = ClassModel::where('school_id', $schoolId)->orderBy('sort_order')->get();
        }

        $results = collect();
        $exam = null;

        if ($request->filled('exam_id')) {
            $exam = Exam::findOrFail($request->exam_id);
            if ($exam->school_id != $schoolId) abort(403);

            $query = ExamResult::where('exam_id', $exam->id)->with('student.class');

            // Students see only their own result
            if ($isStudent && $student) {
                $studentIds = [$student->id];
                // Include siblings for parent
                if ($role === 'parent' && $student->family_id) {
                    $studentIds = Student::where('family_id', $student->family_id)
                        ->where('school_id', $schoolId)->pluck('id')->toArray();
                }
                $query->whereIn('student_id', $studentIds);
            } elseif ($request->filled('class_id')) {
                $query->whereHas('student', fn($q) => $q->where('class_id', $request->class_id));
            }

            $results = $query->orderBy('rank')->get();
        }

        return view('marks.results', compact('exams', 'classes', 'results', 'exam'));
    }

    // ── MARKSHEET (individual student) ──
    public function marksheet(Exam $exam, Student $student)
    {
        $schoolId = session('school_id');
        if ($exam->school_id != $schoolId) abort(403);

        // Students/parents can only view their own (or sibling) marksheet
        $user = auth()->user();
        if (in_array($user->role, ['student', 'parent'])) {
            $myStudent = Student::where('school_id', $schoolId)
                ->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhere('admission_no', $user->email)
                      ->orWhere('phone', $user->email);
                })->first();

            $allowedIds = $myStudent ? [$myStudent->id] : [];
            if ($myStudent && $user->role === 'parent' && $myStudent->family_id) {
                $allowedIds = Student::where('family_id', $myStudent->family_id)
                    ->where('school_id', $schoolId)->pluck('id')->toArray();
            }
            if (!in_array($student->id, $allowedIds)) abort(403);
        }

        $schedules = ExamSchedule::where('exam_id', $exam->id)
            ->where('class_id', $student->class_id)
            ->orderBy('subject')
            ->get();

        $marks = ExamMark::whereIn('exam_schedule_id', $schedules->pluck('id'))
            ->where('student_id', $student->id)
            ->get()
            ->keyBy('exam_schedule_id');

        $result = ExamResult::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();

        $school = \DB::table('schools')->where('id', $schoolId)->first();

        return view('marks.marksheet', compact('exam', 'student', 'schedules', 'marks', 'result', 'school'));
    }
}
