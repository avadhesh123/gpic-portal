<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Staff;
use App\Models\Attendance;
use App\Models\FeePayment;
use App\Models\Notice;
use App\Models\ClassModel;
use App\Models\AcademicSession;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Redirect super_admin to their panel
        if (auth()->user()->role === 'super_admin') {
            return redirect()->route('superadmin.dashboard');
        }

        $session = AcademicSession::active();
        $sessionId = $session?->id;
        $today = Carbon::today();

        $totalStudents = Student::where('status', 'active')
            ->when($sessionId, fn($q) => $q->where('academic_session_id', $sessionId))
            ->count();

        $totalStaff = Staff::where('is_active', true)->count();
        $teachers = Staff::where('is_active', true)->where('designation', 'teacher')->count();

        $presentToday = Attendance::whereDate('date', $today)->where('status', 'present')->count();
        $attendancePct = $totalStudents > 0 ? round(($presentToday / $totalStudents) * 100) : 0;

        $feeCollectedMonth = FeePayment::whereMonth('payment_date', $today->month)
            ->whereYear('payment_date', $today->year)->sum('amount');

        $stats = [
            'total_students' => $totalStudents,
            'new_admissions' => Student::where('status', 'active')
                ->when($sessionId, fn($q) => $q->where('academic_session_id', $sessionId))
                ->whereMonth('admission_date', $today->month)->count(),
            'attendance_pct' => $attendancePct,
            'present_today' => $presentToday,
            'fee_collected_month' => $feeCollectedMonth,
            'fee_pending' => 0, // Calculate from invoices
            'total_staff' => $totalStaff,
            'teachers' => $teachers,
        ];

        // Attendance by class
        $classAttendance = ClassModel::orderBy('sort_order')
            ->get()
            ->map(function ($class) use ($today, $sessionId) {
                $total = $class->students()->where('status', 'active')
                    ->when($sessionId, fn($q) => $q->where('academic_session_id', $sessionId))
                    ->count();
                $present = Attendance::where('class_id', $class->id)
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
            ->orderByDesc('created_at')->limit(5)->get();

        $notices = Notice::where('is_active', true)
            ->orderByDesc('published_at')->limit(5)->get();

        return view('dashboard.index', compact('stats', 'classAttendance', 'recentPayments', 'notices'));
    }
}
