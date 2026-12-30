<?php
namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Student;
use Illuminate\Http\Request;

class FamilyController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = session('school_id');
        $query = Family::where('school_id', $schoolId)->with('students.class');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('father_name', 'ilike', "%{$s}%")
                  ->orWhere('mother_name', 'ilike', "%{$s}%")
                  ->orWhere('family_code', 'ilike', "%{$s}%");
            });
        }

        $families = $query->orderBy('father_name')->paginate(30);
        return view('families.index', compact('families'));
    }

    public function create()
    {
        $schoolId = session('school_id');
        $unlinkedStudents = Student::where('school_id', $schoolId)
            ->whereNull('family_id')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
        return view('families.create', compact('unlinkedStudents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'father_name' => 'required|string|max:255',
            'student_ids' => 'required|array|min:1',
        ]);

        $family = Family::create([
            'school_id' => session('school_id'),
            'family_code' => 'FAM-' . str_pad((Family::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT),
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'guardian_phone' => $request->guardian_phone,
            'guardian_email' => $request->guardian_email,
            'address' => $request->address,
        ]);

        Student::whereIn('id', $request->student_ids)->update(['family_id' => $family->id]);

        return redirect()->route('families.index')->with('success', 'Family created with ' . count($request->student_ids) . ' siblings linked!');
    }

    public function show(Family $family)
    {
        $family->load(['students.class', 'students.section', 'students.feeInvoices']);
        $schoolId = session('school_id');
        $unlinkedStudents = Student::where('school_id', $schoolId)
            ->whereNull('family_id')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
        return view('families.show', compact('family', 'unlinkedStudents'));
    }

    public function linkStudent(Request $request, Family $family)
    {
        $request->validate(['student_id' => 'required|exists:students,id']);
        Student::where('id', $request->student_id)->update(['family_id' => $family->id]);
        return back()->with('success', 'Student linked to family!');
    }

    public function unlinkStudent(Family $family, Student $student)
    {
        $student->update(['family_id' => null]);
        return back()->with('success', 'Student removed from family.');
    }
}
