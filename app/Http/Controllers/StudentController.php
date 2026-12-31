<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassModel;
use App\Models\Section;
use App\Models\AcademicSession;
use App\Models\TransportRoute;
use App\Models\Family;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = session('school_id');
        $query = Student::with(['class', 'section', 'family'])->where('school_id', $schoolId);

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
        $classes = ClassModel::where('school_id', $schoolId)->orderBy('sort_order')->get();

        return view('students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $schoolId = session('school_id');
        $classes = ClassModel::with('sections')->where('school_id', $schoolId)->orderBy('sort_order')->get();
        $sessions = AcademicSession::where('school_id', $schoolId)->orderByDesc('start_date')->get();
        $routes = TransportRoute::where('school_id', $schoolId)->where('is_active', true)->with('stops')->get();
        $families = Family::where('school_id', $schoolId)->orderBy('father_name')->get();
        return view('students.create', compact('classes', 'sessions', 'routes', 'families'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'guardian_phone' => 'required|string|max:15',
            'gender' => 'required',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $schoolId = session('school_id');
        $data = $request->all();
        $data['school_id'] = $schoolId;
        $data['academic_session_id'] = AcademicSession::where('school_id', $schoolId)->where('is_active', true)->value('id') ?? 1;
        $schoolCode = \App\Models\School::where('id', $schoolId)->value('code') ?? 'SCH';

        // Generate unique admission_no
        $prefix = strtoupper($schoolCode) . '-' . date('Y') . '-';
        $lastNo = Student::where('admission_no', 'like', $prefix . '%')->count();
        do {
            $lastNo++;
            $admissionNo = $prefix . str_pad($lastNo, 4, '0', STR_PAD_LEFT);
        } while (Student::where('admission_no', $admissionNo)->exists());

        $data['admission_no'] = $admissionNo;
        $data['admission_date'] = $data['admission_date'] ?? now();
        $data['status'] = 'active';

        // Auto-create user account (admission_no = username & password)
        // Skip if user with this email already exists (re-submission)
        $user = User::where('email', $admissionNo)->first();
        if (!$user) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $admissionNo,
                'phone' => $data['phone'] ?? $data['guardian_phone'] ?? null,
                'password' => Hash::make($admissionNo),
                'role' => 'student',
                'school_id' => $schoolId,
                'is_active' => true,
            ]);
        }

        $data['user_id'] = $user->id;
        Student::create($data);

        return redirect()->route('students.index')->with('success', "Student added! Login: {$admissionNo} / Password: {$admissionNo}");
    }

    public function show(Student $student)
    {
        $student->load(['class', 'section', 'feeInvoices', 'attendances', 'family.students.class', 'transportRoute', 'transportStop']);
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $schoolId = session('school_id');
        $classes = ClassModel::with('sections')->where('school_id', $schoolId)->orderBy('sort_order')->get();
        $sessions = AcademicSession::where('school_id', $schoolId)->orderByDesc('start_date')->get();
        $routes = TransportRoute::where('school_id', $schoolId)->where('is_active', true)->with('stops')->get();
        $families = Family::where('school_id', $schoolId)->orderBy('father_name')->get();
        return view('students.edit', compact('student', 'classes', 'sessions', 'routes', 'families'));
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
        return response()->json(Section::where('class_id', $classId)->get(['id', 'name']));
    }

    // ── CSV DOWNLOAD ──
    public function exportCsv(Request $request)
    {
        $schoolId = session('school_id');
        $query = Student::with(['class', 'section', 'family', 'transportRoute', 'transportStop'])
            ->where('school_id', $schoolId);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $students = $query->orderBy('name')->get();

        $csv = "Admission No,Name,Father Name,Mother Name,Gender,DOB,Phone,Guardian Phone,Class,Section,Address,Aadhar,Family Code,Transport Route,Transport Stop,Status\n";
        foreach ($students as $s) {
            $csv .= implode(',', [
                $s->admission_no,
                '"' . str_replace('"', '""', $s->name) . '"',
                '"' . str_replace('"', '""', $s->father_name) . '"',
                '"' . str_replace('"', '""', $s->mother_name ?? '') . '"',
                $s->gender,
                $s->dob ? $s->dob->format('Y-m-d') : '',
                $s->phone ?? '',
                $s->guardian_phone ?? '',
                $s->class->name ?? '',
                $s->section->name ?? '',
                '"' . str_replace('"', '""', $s->address ?? '') . '"',
                $s->aadhar ?? '',
                $s->family->family_code ?? '',
                $s->transportRoute->route_name ?? '',
                $s->transportStop->stop_name ?? '',
                $s->status,
            ]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="students_' . date('Y-m-d') . '.csv"',
        ]);
    }

    // ── CSV UPLOAD ──
    public function showImport()
    {
        $schoolId = session('school_id');
        $classes = ClassModel::where('school_id', $schoolId)->orderBy('sort_order')->get();
        return view('students.import', compact('classes'));
    }

    public function importCsv(Request $request)
    {
        $request->validate(['csv_file' => 'required|file|mimes:csv,txt|max:5120']);

        $schoolId = session('school_id');
        $sessionId = AcademicSession::where('school_id', $schoolId)->where('is_active', true)->value('id') ?? 1;

        $file = $request->file('csv_file');
        $rows = array_map('str_getcsv', file($file->getRealPath()));
        $header = array_map('strtolower', array_map('trim', array_shift($rows)));

        $imported = 0;
        $errors = [];

        foreach ($rows as $i => $row) {
            if (count($row) < 4) continue;
            $data = array_combine($header, array_pad($row, count($header), ''));

            $name = trim($data['name'] ?? '');
            $fatherName = trim($data['father name'] ?? $data['father_name'] ?? '');

            if (empty($name) || empty($fatherName)) {
                $errors[] = "Row " . ($i + 2) . ": Name and Father Name required.";
                continue;
            }

            $className = trim($data['class'] ?? '');
            $sectionName = trim($data['section'] ?? 'A');

            $class = ClassModel::where('school_id', $schoolId)->where('name', 'ilike', $className)->first();
            if (!$class) {
                $errors[] = "Row " . ($i + 2) . ": Class '{$className}' not found.";
                continue;
            }

            $section = Section::where('class_id', $class->id)->where('name', 'ilike', $sectionName)->first()
                     ?? Section::where('class_id', $class->id)->first();
            if (!$section) {
                $errors[] = "Row " . ($i + 2) . ": No section for class '{$className}'.";
                continue;
            }

            Student::create([
                'school_id' => $schoolId,
                'name' => $name,
                'father_name' => $fatherName,
                'mother_name' => trim($data['mother name'] ?? $data['mother_name'] ?? ''),
                'gender' => strtolower(trim($data['gender'] ?? 'male')),
                'dob' => !empty($data['dob']) ? $data['dob'] : null,
                'phone' => trim($data['phone'] ?? ''),
                'guardian_phone' => trim($data['guardian phone'] ?? $data['guardian_phone'] ?? ''),
                'address' => trim($data['address'] ?? ''),
                'aadhar' => trim($data['aadhar'] ?? ''),
                'class_id' => $class->id,
                'section_id' => $section->id,
                'academic_session_id' => $sessionId,
                'admission_no' => strtoupper(\App\Models\School::where('id', $schoolId)->value('code') ?? 'SCH') . '-' . date('Y') . '-' . str_pad((Student::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT),
                'admission_date' => now(),
                'status' => 'active',
            ]);
            $imported++;
        }

        $msg = "{$imported} students imported!";
        if (count($errors) > 0) {
            $msg .= " " . count($errors) . " rows had errors.";
            session()->flash('import_errors', $errors);
        }

        return redirect()->route('students.index')->with('success', $msg);
    }

    // ── STUDENT ID CARDS ──
    public function idCards(Request $request)
    {
        $schoolId = session('school_id');
        $school = \App\Models\School::find($schoolId);
        $classes = ClassModel::with('sections')->where('school_id', $schoolId)->orderBy('sort_order')->get();

        if (!$request->filled('class_id')) {
            return view('students.id-cards-select', compact('classes'));
        }

        $query = Student::with(['class', 'section'])
            ->where('school_id', $schoolId)
            ->where('class_id', $request->class_id)
            ->where('status', 'active');

        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        $students = $query->orderBy('name')->get();
        return view('students.id-card', compact('students', 'school'));
    }
}
