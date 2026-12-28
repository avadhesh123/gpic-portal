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
        $classes = ClassModel::with(['sections', 'subjects'])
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
        ClassModel::create([
            'school_id' => $schoolId,
            'name' => $request->name,
            'numeric_name' => $request->numeric_name ?? 0,
            'sort_order' => $maxSort + 1,
        ]);
        return redirect()->route('classes.index')->with('success', 'Class added!');
    }

    public function addSection(Request $request, ClassModel $classModel)
    {
        $request->validate(['name' => 'required|string|max:10']);
        Section::create(['class_id' => $classModel->id, 'name' => $request->name]);
        return redirect()->route('classes.index')->with('success', 'Section added!');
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
