<?php
namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\Section;
use App\Models\Subject;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $schoolId = session('school_id');
        $classes = ClassModel::with(['sections.students', 'subjects'])
            ->where('school_id', $schoolId)
            ->withCount(['students' => fn($q) => $q->where('school_id', $schoolId)])
            ->orderBy('sort_order')->get();
        return view('classes.index', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:50']);
        $schoolId = session('school_id');
        $maxSort = ClassModel::where('school_id', $schoolId)->max('sort_order') ?? 0;
        $class = ClassModel::create([
            'school_id' => $schoolId,
            'name' => $request->name,
            'numeric_name' => $request->numeric_name ?? 0,
            'sort_order' => $maxSort + 1,
        ]);
        // Create default section A
        Section::create(['class_id' => $class->id, 'name' => 'A']);
        return redirect()->route('classes.index')->with('success', 'Class added with default section A!');
    }

    public function addSection(Request $request, ClassModel $classModel)
    {
        $request->validate(['name' => 'required|string|max:10']);
        Section::create(['class_id' => $classModel->id, 'name' => $request->name]);
        return redirect()->route('classes.index')->with('success', 'Section added!');
    }

    public function deleteSection(Section $section)
    {
        // Check if it's the only section (default) — cannot delete
        $totalSections = Section::where('class_id', $section->class_id)->count();
        if ($totalSections <= 1) {
            return back()->with('error', 'Cannot delete the default section. Each class must have at least one section.');
        }

        // Check if section has students
        $studentCount = $section->students()->count();
        if ($studentCount > 0) {
            return back()->with('error', "Cannot delete section {$section->name} — it has {$studentCount} student(s). Move them first.");
        }

        $name = $section->name;
        $section->delete();
        return back()->with('success', "Section {$name} deleted.");
    }

    public function destroy(ClassModel $classModel)
    {
        if ($classModel->students()->count() > 0) {
            return back()->with('error', 'Cannot delete class with students.');
        }
        $classModel->sections()->delete();
        $classModel->delete();
        return redirect()->route('classes.index')->with('success', 'Class deleted.');
    }
}
