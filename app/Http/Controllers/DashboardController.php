<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Staff;
use App\Models\Attendance;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\Notice;
use App\Models\ClassModel;
use App\Models\AcademicSession;
use App\Models\ExamResult;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'super_admin') {
            return redirect()->route('superadmin.dashboard');
        }

        $role = auth()->user()->role;

        if (in_array($role, ['student', 'parent'])) {
            return $this->studentDashboard();
        }

        return $this->adminDashboard();
    }

    // ── ADMIN / TEACHER DASHBOARD ──
    private function adminDashboard()
    {
        $schoolId = session('school_id');
        $session = AcademicSession::where('school_id', $schoolId)->where('is_active', true)->first();
        $sessionId = $session?->id;
        $today = Carbon::today();

        $totalStudents = Student::where('school_id', $schoolId)->where('status', 'active')
            ->when($sessionId, fn($q) => $q->where('academic_session_id', $sessionId))
            ->count();

        $totalStaff = Staff::where('school_id', $schoolId)->where('is_active', true)->count();
        $teachers = Staff::where('school_id', $schoolId)->where('is_active', true)->where('designation', 'teacher')->count();

        $presentToday = Attendance::where('school_id', $schoolId)->whereDate('date', $today)->where('status', 'present')->count();
        $attendancePct = $totalStudents > 0 ? round(($presentToday / $totalStudents) * 100) : 0;

        $feeCollectedMonth = FeePayment::whereHas('student', fn($q) => $q->where('school_id', $schoolId))
            ->whereMonth('payment_date', $today->month)
            ->whereYear('payment_date', $today->year)->sum('amount');

        $stats = [
            'total_students' => $totalStudents,
            'new_admissions' => Student::where('school_id', $schoolId)->where('status', 'active')
                ->when($sessionId, fn($q) => $q->where('academic_session_id', $sessionId))
                ->whereMonth('admission_date', $today->month)->count(),
            'attendance_pct' => $attendancePct,
            'present_today' => $presentToday,
            'fee_collected_month' => $feeCollectedMonth,
            'fee_pending' => 0,
            'total_staff' => $totalStaff,
            'teachers' => $teachers,
        ];

        $classAttendance = ClassModel::where('school_id', $schoolId)->orderBy('sort_order')
            ->get()
            ->map(function ($class) use ($today, $sessionId, $schoolId) {
                $total = $class->students()->where('status', 'active')
                    ->where('school_id', $schoolId)
                    ->when($sessionId, fn($q) => $q->where('academic_session_id', $sessionId))
                    ->count();
                $present = Attendance::where('class_id', $class->id)
                    ->where('school_id', $schoolId)
                    ->whereDate('date', $today)->where('status', 'present')->count();
                return [
                    'class' => $class->name,
                    'total' => $total,
                    'present' => $present,
                    'absent' => $total - $present,
                ];
            })
            ->filter(fn($c) => $c['total'] > 0)
            ->values();

        $recentPayments = FeePayment::with('student.class')
            ->whereHas('student', fn($q) => $q->where('school_id', $schoolId))
            ->orderByDesc('created_at')->limit(5)->get();

        $notices = Notice::where('school_id', $schoolId)->where('is_active', true)
            ->orderByDesc('published_at')->limit(5)->get();

        return view('dashboard.index', compact('stats', 'classAttendance', 'recentPayments', 'notices'));
    }

    // ── STUDENT / PARENT DASHBOARD ──
    private function studentDashboard()
    {
        $schoolId = session('school_id');
        $user = auth()->user();

        // Find student(s) linked to this user
        $students = Student::where('school_id', $schoolId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->with(['class', 'section', 'transportStop'])
            ->get();

        // For parent: also show siblings via family_id
        if ($user->role === 'parent' && $students->isNotEmpty()) {
            $familyIds = $students->pluck('family_id')->filter();
            if ($familyIds->isNotEmpty()) {
                $siblings = Student::where('school_id', $schoolId)
                    ->whereIn('family_id', $familyIds)
                    ->where('status', 'active')
                    ->with(['class', 'section', 'transportStop'])
                    ->get();
                $students = $siblings->unique('id');
            }
        }

        // Fallback: try matching by admission_no or phone
        if ($students->isEmpty()) {
            $students = Student::where('school_id', $schoolId)
                ->where('status', 'active')
                ->where(function ($q) use ($user) {
                    $q->where('admission_no', $user->email)
                      ->orWhere('phone', $user->email);
                })
                ->with(['class', 'section', 'transportStop'])
                ->get();
        }

        $studentIds = $students->pluck('id');

        // Attendance summary for this month
        $today = Carbon::today();
        $attendanceData = [];
        foreach ($students as $student) {
            $totalDays = Attendance::where('student_id', $student->id)
                ->whereMonth('date', $today->month)
                ->whereYear('date', $today->year)
                ->count();
            $presentDays = Attendance::where('student_id', $student->id)
                ->whereMonth('date', $today->month)
                ->whereYear('date', $today->year)
                ->where('status', 'present')
                ->count();
            $attendanceData[$student->id] = [
                'total' => $totalDays,
                'present' => $presentDays,
                'pct' => $totalDays > 0 ? round(($presentDays / $totalDays) * 100) : 0,
            ];
        }

        // Fee invoices
        $invoices = FeeInvoice::whereIn('student_id', $studentIds)
            ->with('items')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $totalDue = $invoices->where('status', '!=', 'paid')->sum('total_amount');
        $totalPaid = FeePayment::whereIn('student_id', $studentIds)->sum('amount');

        // Recent payments
        $payments = FeePayment::whereIn('student_id', $studentIds)
            ->orderByDesc('payment_date')
            ->limit(5)
            ->get();

        // Exam results
        $results = ExamResult::whereIn('student_id', $studentIds)
            ->with('exam')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // Notices (only for students/parents/all)
        $notices = Notice::where('school_id', $schoolId)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where('target', 'all')
                  ->orWhere('target', 'student')
                  ->orWhere('target', 'parent');
            })
            ->orderByDesc('published_at')
            ->limit(5)
            ->get();

        return view('dashboard.student', compact(
            'students', 'attendanceData', 'invoices', 'totalDue', 'totalPaid',
            'payments', 'results', 'notices'
        ));
    }
}
