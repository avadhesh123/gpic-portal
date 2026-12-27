<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassModel;
use App\Models\Section;
use App\Models\AcademicSession;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['class', 'section']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'ilike', "%{$s}%")
                  ->orWhere('admission_no', 'ilike', "%{$s}%")
                  ->orWhere('father_name', 'ilike', "%{$s}%");
            });
        }

        $students = $query->orderBy('name')->paginate(30);
        $classes = ClassModel::orderBy('sort_order')->get();

        return view('students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = ClassModel::with('sections')->orderBy('sort_order')->get();
        $sessions = AcademicSession::orderByDesc('start_date')->get();
        return view('students.create', compact('classes', 'sessions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'gender' => 'required',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $data = $request->all();
        $data['academic_session_id'] = AcademicSession::where('is_current', true)->value('id') ?? 1;
        $data['admission_no'] = 'GPIC-' . date('Y') . '-' . str_pad(Student::count() + 1, 4, '0', STR_PAD_LEFT);
        $data['admission_date'] = $data['admission_date'] ?? now();
        $data['status'] = 'active';

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }

    public function show(Student $student)
    {
        $student->load(['class', 'section', 'feeInvoices', 'attendances']);
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classes = ClassModel::with('sections')->orderBy('sort_order')->get();
        $sessions = AcademicSession::orderByDesc('start_date')->get();
        return view('students.edit', compact('student', 'classes', 'sessions'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Student updated!');
    }

    public function destroy(Student $student)
    {
        $student->update(['status' => 'inactive']);
        return redirect()->route('students.index')->with('success', 'Student deactivated.');
    }

    public function getSections($classId)
    {
        $sections = Section::where('class_id', $classId)->get(['id', 'name']);
        return response()->json($sections);
    }
}
