<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\ClassModel;
use App\Models\Section;
use App\Models\AcademicSession;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = session('school_id');
        $classes = ClassModel::with('sections')->where('school_id', $schoolId)->orderBy('sort_order')->get();
        $students = collect();
        $attendances = collect();
        $selectedDate = $request->get('date', date('Y-m-d'));

        if ($request->filled('class_id') && $request->filled('section_id')) {
            $students = Student::where('school_id', $schoolId)
                ->where('class_id', $request->class_id)
                ->where('section_id', $request->section_id)
                ->where('status', 'active')
                ->orderBy('name')
                ->get();

            $attendances = Attendance::where('school_id', $schoolId)
                ->where('date', $selectedDate)
                ->where('class_id', $request->class_id)
                ->where('section_id', $request->section_id)
                ->pluck('status', 'student_id');
        }

        return view('attendance.index', compact('classes', 'students', 'attendances', 'selectedDate'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'class_id' => 'required',
            'section_id' => 'required',
        ]);

        $schoolId = session('school_id');
        $sessionId = AcademicSession::where('school_id', $schoolId)->where('is_active', true)->value('id') ?? 1;

        foreach ($request->input('attendance', []) as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $request->date,
                    'class_id' => $request->class_id,
                    'section_id' => $request->section_id,
                ],
                [
                    'school_id' => $schoolId,
                    'status' => $status,
                    'academic_session_id' => $sessionId,
                    'marked_by' => auth()->id(),
                ]
            );
        }

        return redirect()->route('attendance.index', [
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'date' => $request->date,
        ])->with('success', 'Attendance saved!');
    }
}
