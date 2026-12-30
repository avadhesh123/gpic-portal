<?php
namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\ClassModel;
use App\Models\AcademicSession;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $schoolId = session('school_id');
        $exams = Exam::where('school_id', $schoolId)
            ->withCount('schedules')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('exams.index', compact('exams'));
    }

    public function create()
    {
        return view('exams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'exam_type' => 'required|in:unit_test,half_yearly,annual',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string|max:500',
        ]);

        $schoolId = session('school_id');
        $sessionId = AcademicSession::where('school_id', $schoolId)->where('is_active', true)->value('id');

        Exam::create([
            'school_id' => $schoolId,
            'academic_session_id' => $sessionId,
            'name' => $request->name,
            'exam_type' => $request->exam_type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'upcoming',
            'description' => $request->description,
        ]);

        return redirect()->route('exams.index')->with('success', 'Exam created successfully!');
    }

    public function show(Exam $exam)
    {
        $schoolId = session('school_id');
        if ($exam->school_id != $schoolId) abort(403);

        $schedules = ExamSchedule::where('exam_id', $exam->id)
            ->orderBy('exam_date')
            ->orderBy('start_time')
            ->get()
            ->groupBy('class_id');

        $classes = ClassModel::where('school_id', $schoolId)->orderBy('sort_order')->get()->keyBy('id');

        return view('exams.show', compact('exam', 'schedules', 'classes'));
    }

    public function edit(Exam $exam)
    {
        if ($exam->school_id != session('school_id')) abort(403);
        return view('exams.edit', compact('exam'));
    }

    public function update(Request $request, Exam $exam)
    {
        if ($exam->school_id != session('school_id')) abort(403);

        $request->validate([
            'name' => 'required|string|max:100',
            'exam_type' => 'required|in:unit_test,half_yearly,annual',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:upcoming,ongoing,completed',
            'description' => 'nullable|string|max:500',
        ]);

        $exam->update($request->only('name', 'exam_type', 'start_date', 'end_date', 'status', 'description'));
        return redirect()->route('exams.show', $exam)->with('success', 'Exam updated!');
    }

    public function destroy(Exam $exam)
    {
        if ($exam->school_id != session('school_id')) abort(403);
        $exam->delete();
        return redirect()->route('exams.index')->with('success', 'Exam deleted!');
    }

    // ── SCHEDULE MANAGEMENT ──

    public function addSchedule(Exam $exam)
    {
        if ($exam->school_id != session('school_id')) abort(403);
        $classes = ClassModel::where('school_id', session('school_id'))->orderBy('sort_order')->get();
        return view('exams.add-schedule', compact('exam', 'classes'));
    }

    public function storeSchedule(Request $request, Exam $exam)
    {
        if ($exam->school_id != session('school_id')) abort(403);

        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subjects' => 'required|array|min:1',
            'subjects.*.name' => 'required|string|max:100',
            'subjects.*.date' => 'required|date',
            'subjects.*.start_time' => 'nullable',
            'subjects.*.end_time' => 'nullable',
            'subjects.*.total_marks' => 'required|numeric|min:1',
            'subjects.*.passing_marks' => 'required|numeric|min:0',
            'subjects.*.room' => 'nullable|string|max:50',
        ]);

        foreach ($request->subjects as $subj) {
            ExamSchedule::create([
                'exam_id' => $exam->id,
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'subject' => $subj['name'],
                'exam_date' => $subj['date'],
                'start_time' => $subj['start_time'] ?? null,
                'end_time' => $subj['end_time'] ?? null,
                'total_marks' => $subj['total_marks'],
                'passing_marks' => $subj['passing_marks'],
                'room' => $subj['room'] ?? null,
            ]);
        }

        // Auto-update exam date range
        $firstDate = ExamSchedule::where('exam_id', $exam->id)->min('exam_date');
        $lastDate = ExamSchedule::where('exam_id', $exam->id)->max('exam_date');
        $exam->update(['start_date' => $firstDate, 'end_date' => $lastDate]);

        return redirect()->route('exams.show', $exam)->with('success', 'Schedule added for ' . ClassModel::find($request->class_id)->name . '!');
    }

    public function deleteSchedule(ExamSchedule $schedule)
    {
        $exam = $schedule->exam;
        if ($exam->school_id != session('school_id')) abort(403);
        $schedule->delete();
        return redirect()->route('exams.show', $exam)->with('success', 'Schedule entry removed.');
    }
}
