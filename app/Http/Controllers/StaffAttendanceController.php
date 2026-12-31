<?php
namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StaffAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = session('school_id');
        $selectedDate = $request->get('date', date('Y-m-d'));

        $staffMembers = Staff::where('school_id', $schoolId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $attendances = DB::table('staff_attendance')
            ->where('school_id', $schoolId)
            ->where('date', $selectedDate)
            ->pluck('status', 'staff_id');

        return view('staff.attendance', compact('staffMembers', 'attendances', 'selectedDate'));
    }

    public function store(Request $request)
    {
        $request->validate(['date' => 'required|date']);
        $schoolId = session('school_id');

        foreach ($request->input('attendance', []) as $staffId => $status) {
            DB::table('staff_attendance')->updateOrInsert(
                ['staff_id' => $staffId, 'date' => $request->date],
                [
                    'school_id' => $schoolId,
                    'status' => $status,
                    'marked_by' => auth()->id(),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        return redirect()->route('staff-attendance.index', ['date' => $request->date])
            ->with('success', 'Staff attendance saved!');
    }

    public function report(Request $request)
    {
        $schoolId = session('school_id');
        $month = $request->get('month', date('n'));
        $year = $request->get('year', date('Y'));

        $staffMembers = Staff::where('school_id', $schoolId)->where('is_active', true)->orderBy('name')->get();

        $report = $staffMembers->map(function ($staff) use ($month, $year, $schoolId) {
            $records = DB::table('staff_attendance')
                ->where('staff_id', $staff->id)
                ->where('school_id', $schoolId)
                ->whereMonth('date', $month)
                ->whereYear('date', $year)
                ->get();

            return [
                'name' => $staff->name,
                'designation' => $staff->designation ?? '-',
                'working' => $records->count(),
                'present' => $records->where('status', 'present')->count(),
                'absent' => $records->where('status', 'absent')->count(),
                'late' => $records->where('status', 'late')->count(),
                'leave' => $records->where('status', 'leave')->count(),
            ];
        });

        return view('staff.attendance-report', compact('report', 'month', 'year'));
    }
}
