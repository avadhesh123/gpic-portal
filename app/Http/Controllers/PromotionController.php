<?php
namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\Student;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = session('school_id');
        $classes = ClassModel::with('sections')->where('school_id', $schoolId)->orderBy('sort_order')->get();
        $students = collect();

        if ($request->filled('from_class_id')) {
            $query = Student::where('school_id', $schoolId)
                ->where('class_id', $request->from_class_id)
                ->where('status', 'active')
                ->with(['class', 'section']);

            if ($request->filled('from_section_id')) {
                $query->where('section_id', $request->from_section_id);
            }
            $students = $query->orderBy('name')->get();
        }

        return view('students.promote', compact('classes', 'students'));
    }

    public function promote(Request $request)
    {
        $request->validate([
            'to_class_id' => 'required|exists:classes,id',
            'to_section_id' => 'required|exists:sections,id',
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'exists:students,id',
        ]);

        $count = 0;
        DB::transaction(function () use ($request, &$count) {
            foreach ($request->student_ids as $id) {
                $student = Student::find($id);
                if ($student) {
                    DB::table('promotion_history')->insert([
                        'student_id' => $student->id,
                        'from_class_id' => $student->class_id,
                        'from_section_id' => $student->section_id,
                        'to_class_id' => $request->to_class_id,
                        'to_section_id' => $request->to_section_id,
                        'promoted_by' => auth()->id(),
                        'promoted_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $student->update([
                        'class_id' => $request->to_class_id,
                        'section_id' => $request->to_section_id,
                    ]);
                    $count++;
                }
            }
        });

        return redirect()->route('promotion.index')->with('success', "{$count} students promoted successfully!");
    }
}
