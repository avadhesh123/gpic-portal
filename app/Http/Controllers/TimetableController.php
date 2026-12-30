<?php
namespace App\Http\Controllers;

use App\Models\Timetable;
use App\Models\ClassModel;
use App\Models\Staff;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    private $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

    public function index(Request $request)
    {
        $schoolId = session('school_id');
        $user = auth()->user();
        $role = $user->role;

        // Students/parents see only their own class
        if (in_array($role, ['student', 'parent'])) {
            $student = \App\Models\Student::where('school_id', $schoolId)
                ->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhere('admission_no', $user->email)
                      ->orWhere('phone', $user->email);
                })->first();

            $classes = $student
                ? ClassModel::where('id', $student->class_id)->get()
                : collect();
            $teachers = collect();

            // Auto-select class for student
            if ($student && !$request->filled('class_id')) {
                return redirect()->route('timetable.index', ['class_id' => $student->class_id]);
            }
        } else {
            $classes = ClassModel::where('school_id', $schoolId)->orderBy('sort_order')->get();
            $teachers = Staff::where('school_id', $schoolId)->orderBy('name')->get();
        }

        $timetable = collect();
        $periods = [];

        if ($request->filled('class_id')) {
            $query = Timetable::where('school_id', $schoolId)->where('class_id', $request->class_id);
            if ($request->filled('section_id')) {
                $query->where('section_id', $request->section_id);
            }
            $timetable = $query->orderBy('period_no')->get()->groupBy('day');

            // Get unique periods sorted
            $periods = Timetable::where('school_id', $schoolId)
                ->where('class_id', $request->class_id)
                ->select('period_no', 'start_time', 'end_time')
                ->distinct()
                ->orderBy('period_no')
                ->get();
        }

        return view('timetable.index', compact('classes', 'teachers', 'timetable', 'periods'));
    }

    public function create(Request $request)
    {
        $schoolId = session('school_id');
        $classes = ClassModel::with('sections')->where('school_id', $schoolId)->orderBy('sort_order')->get();
        $teachers = Staff::where('school_id', $schoolId)->orderBy('name')->get();
        return view('timetable.create', compact('classes', 'teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'entries' => 'required|array|min:1',
            'entries.*.day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'entries.*.period_no' => 'required|integer|min:1',
            'entries.*.start_time' => 'required',
            'entries.*.end_time' => 'required',
            'entries.*.subject' => 'required|string|max:100',
        ]);

        $schoolId = session('school_id');
        $conflicts = [];
        $count = 0;

        foreach ($request->entries as $entry) {
            // Check teacher conflict
            if (!empty($entry['teacher_id'])) {
                $conflict = Timetable::where('school_id', $schoolId)
                    ->where('teacher_id', $entry['teacher_id'])
                    ->where('day', $entry['day'])
                    ->where('period_no', $entry['period_no'])
                    ->where('class_id', '!=', $request->class_id)
                    ->first();

                if ($conflict) {
                    $teacher = Staff::find($entry['teacher_id']);
                    $conflicts[] = "{$teacher->name} already assigned to another class on {$entry['day']} Period {$entry['period_no']}";
                    continue;
                }
            }

            Timetable::updateOrCreate(
                [
                    'school_id' => $schoolId,
                    'class_id' => $request->class_id,
                    'section_id' => $request->section_id,
                    'day' => $entry['day'],
                    'period_no' => $entry['period_no'],
                ],
                [
                    'start_time' => $entry['start_time'],
                    'end_time' => $entry['end_time'],
                    'subject' => $entry['subject'],
                    'teacher_id' => $entry['teacher_id'] ?? null,
                    'room' => $entry['room'] ?? null,
                ]
            );
            $count++;
        }

        $msg = "Timetable saved — {$count} periods!";
        if (!empty($conflicts)) {
            $msg .= ' Conflicts: ' . implode('; ', $conflicts);
        }

        return redirect()->route('timetable.index', ['class_id' => $request->class_id])->with($conflicts ? 'error' : 'success', $msg);
    }

    public function destroy(Request $request)
    {
        $schoolId = session('school_id');
        Timetable::where('school_id', $schoolId)
            ->where('class_id', $request->class_id)
            ->when($request->section_id, fn($q) => $q->where('section_id', $request->section_id))
            ->delete();

        return redirect()->route('timetable.index')->with('success', 'Timetable cleared!');
    }

    // Copy timetable from one section to another
    public function copy(Request $request)
    {
        $request->validate([
            'from_class_id' => 'required',
            'to_class_id' => 'required',
        ]);

        $schoolId = session('school_id');
        $source = Timetable::where('school_id', $schoolId)
            ->where('class_id', $request->from_class_id)
            ->get();

        if ($source->isEmpty()) {
            return redirect()->back()->with('error', 'Source timetable is empty.');
        }

        foreach ($source as $entry) {
            Timetable::updateOrCreate(
                [
                    'school_id' => $schoolId,
                    'class_id' => $request->to_class_id,
                    'section_id' => $request->to_section_id,
                    'day' => $entry->day,
                    'period_no' => $entry->period_no,
                ],
                [
                    'start_time' => $entry->start_time,
                    'end_time' => $entry->end_time,
                    'subject' => $entry->subject,
                    'teacher_id' => $entry->teacher_id,
                    'room' => $entry->room,
                ]
            );
        }

        return redirect()->route('timetable.index', ['class_id' => $request->to_class_id])->with('success', 'Timetable copied!');
    }
}
