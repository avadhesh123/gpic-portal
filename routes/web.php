<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TransportController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\MarksController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\QuestionBankController;
use App\Http\Controllers\PaperController;
use App\Http\Controllers\SchoolLandingController;
use App\Http\Controllers\WhatsappController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\StaffAttendanceController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ═══════════════════════════════════════════
// ALL AUTHENTICATED USERS (dashboard + common)
// ═══════════════════════════════════════════
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // API helpers (used by forms)
    Route::get('/api/sections/{classId}', [StudentController::class, 'getSections'])->name('api.sections');
    Route::get('/api/transport-stops/{routeId}', [TransportController::class, 'getStops'])->name('api.transportStops');

    // ── Student/Parent can view these (read-only) ──
    Route::get('/timetable', [TimetableController::class, 'index'])->name('timetable.index');
    Route::get('/marks/results', [MarksController::class, 'results'])->name('marks.results');
    Route::get('/marks/marksheet/{exam}/{student}', [MarksController::class, 'marksheet'])->name('marks.marksheet');
    Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');

    // Change own password (all users)
    Route::get('/change-password', [PasswordController::class, 'changeForm'])->name('password.change.form');
    Route::post('/change-password', [PasswordController::class, 'change'])->name('password.change');
});

// ═══════════════════════════════════════════
// ADMIN + TEACHER ONLY (all management routes)
// ═══════════════════════════════════════════
Route::middleware(['auth', 'role:super_admin,admin,teacher'])->group(function () {

    // Students

    Route::get('/students-export', [StudentController::class, 'exportCsv'])->name('students.export');
    Route::get('/students-import', [StudentController::class, 'showImport'])->name('students.import');
    Route::post('/students-import', [StudentController::class, 'importCsv'])->name('students.import.store');
    Route::get('/students/id-cards', [StudentController::class, 'idCards'])->name('students.id-cards');
    Route::resource('students', StudentController::class);

    // Classes & Sections
    Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
    Route::post('/classes', [ClassController::class, 'store'])->name('classes.store');
    Route::post('/classes/{classModel}/sections', [ClassController::class, 'addSection'])->name('classes.addSection');
    Route::delete('/classes/{classModel}', [ClassController::class, 'destroy'])->name('classes.destroy');
    Route::delete('/sections/{section}', [ClassController::class, 'deleteSection'])->name('sections.destroy');

    // Attendance
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');

    // Fees
    Route::get('/fees', [FeeController::class, 'index'])->name('fees.index');
    Route::get('/fees/create', [FeeController::class, 'create'])->name('fees.create');
    Route::post('/fees', [FeeController::class, 'store'])->name('fees.store');
    Route::post('/fees/{invoice}/pay', [FeeController::class, 'collectPayment'])->name('fees.pay');
    Route::get('/fees/bulk', [FeeController::class, 'bulkCreate'])->name('fees.bulk');
    Route::post('/fees/bulk', [FeeController::class, 'bulkStore'])->name('fees.bulk.store');
    Route::get('/fees/dues', [FeeController::class, 'duesReport'])->name('fees.dues');
    Route::get('/fees/receipt/{payment}', [FeeController::class, 'receipt'])->name('fees.receipt');
    Route::get('/fees/bulk-receipts', [FeeController::class, 'bulkReceipts'])->name('fees.bulk-receipts');

    // Transport
    Route::get('/transport', [TransportController::class, 'index'])->name('transport.index');
    Route::post('/transport', [TransportController::class, 'store'])->name('transport.store');
    Route::post('/transport/{route}/stops', [TransportController::class, 'addStop'])->name('transport.addStop');
    Route::delete('/transport/{route}', [TransportController::class, 'destroy'])->name('transport.destroy');

    // Families (Siblings)
    Route::get('/families', [FamilyController::class, 'index'])->name('families.index');
    Route::get('/families/create', [FamilyController::class, 'create'])->name('families.create');
    Route::post('/families', [FamilyController::class, 'store'])->name('families.store');
    Route::get('/families/{family}', [FamilyController::class, 'show'])->name('families.show');
    Route::post('/families/{family}/link', [FamilyController::class, 'linkStudent'])->name('families.link');
    Route::delete('/families/{family}/unlink/{student}', [FamilyController::class, 'unlinkStudent'])->name('families.unlink');

    // Staff
    Route::resource('staff', StaffController::class)->except(['show', 'destroy']);

    // Staff Attendance
    Route::get('/staff-attendance', [StaffAttendanceController::class, 'index'])->name('staff-attendance.index');
    Route::post('/staff-attendance', [StaffAttendanceController::class, 'store'])->name('staff-attendance.store');
    Route::get('/staff-attendance/report', [StaffAttendanceController::class, 'report'])->name('staff-attendance.report');

    // Notices (create/delete - admin/teacher)
    Route::get('/notices/create', [NoticeController::class, 'create'])->name('notices.create');
    Route::post('/notices', [NoticeController::class, 'store'])->name('notices.store');
    Route::delete('/notices/{notice}', [NoticeController::class, 'destroy'])->name('notices.destroy');

    // Exams
    Route::resource('exams', ExamController::class);
    Route::get('/exams/{exam}/schedule/add', [ExamController::class, 'addSchedule'])->name('exams.schedule.add');
    Route::post('/exams/{exam}/schedule', [ExamController::class, 'storeSchedule'])->name('exams.schedule.store');
    Route::delete('/schedule/{schedule}', [ExamController::class, 'deleteSchedule'])->name('exams.schedule.delete');

    // Marks Entry & Calculate
    Route::get('/marks', [MarksController::class, 'index'])->name('marks.index');
    Route::post('/marks', [MarksController::class, 'store'])->name('marks.store');
    Route::get('/marks/calculate/{exam}', [MarksController::class, 'calculateResults'])->name('marks.calculate');

    // Timetable (create/edit/delete - admin/teacher)
    Route::get('/timetable/create', [TimetableController::class, 'create'])->name('timetable.create');
    Route::post('/timetable', [TimetableController::class, 'store'])->name('timetable.store');
    Route::delete('/timetable', [TimetableController::class, 'destroy'])->name('timetable.destroy');
    Route::post('/timetable/copy', [TimetableController::class, 'copy'])->name('timetable.copy');

    // Question Bank
    Route::resource('questions', QuestionBankController::class);
    Route::get('/questions-import', [QuestionBankController::class, 'importForm'])->name('questions.import');
    Route::post('/questions-import', [QuestionBankController::class, 'import'])->name('questions.import.store');

    // Papers
    Route::get('/papers', [PaperController::class, 'index'])->name('papers.index');
    Route::get('/papers/create', [PaperController::class, 'create'])->name('papers.create');
    Route::post('/papers', [PaperController::class, 'store'])->name('papers.store');
    Route::post('/papers/auto', [PaperController::class, 'autoGenerate'])->name('papers.auto');
    Route::get('/papers/{paper}', [PaperController::class, 'show'])->name('papers.show');
    Route::get('/papers/{paper}/download', [PaperController::class, 'download'])->name('papers.download');
    Route::delete('/papers/{paper}', [PaperController::class, 'destroy'])->name('papers.destroy');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Reset user password (admin can reset staff/students)
    Route::get('/user/{user}/reset-password', [PasswordController::class, 'resetForm'])->name('password.reset-form');
    Route::post('/user/{user}/reset-password', [PasswordController::class, 'reset'])->name('password.reset-user');

    // Student Promotion
    Route::get('/promotion', [PromotionController::class, 'index'])->name('promotion.index');
    Route::post('/promotion', [PromotionController::class, 'promote'])->name('promotion.promote');
});

// ═══════════════════════════════════════════
// ADMIN ONLY (permissions)
// ═══════════════════════════════════════════
Route::middleware(['auth', 'role:super_admin,admin'])->group(function () {
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::put('/permissions', [PermissionController::class, 'update'])->name('permissions.update');
    Route::get('/permissions/reset', [PermissionController::class, 'reset'])->name('permissions.reset');
});

// ═══════════════════════════════════════════
// SUPER ADMIN PANEL
// ═══════════════════════════════════════════
Route::middleware(['auth', 'role:super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/schools', [SuperAdminController::class, 'schools'])->name('schools');
    Route::get('/schools/create', [SuperAdminController::class, 'createSchool'])->name('schools.create');
    Route::post('/schools', [SuperAdminController::class, 'storeSchool'])->name('schools.store');
    Route::get('/schools/{school}', [SuperAdminController::class, 'showSchool'])->name('schools.show');
    Route::get('/schools/{school}/edit', [SuperAdminController::class, 'editSchool'])->name('schools.edit');
    Route::put('/schools/{school}', [SuperAdminController::class, 'updateSchool'])->name('schools.update');
    Route::post('/schools/{school}/activate', [SuperAdminController::class, 'activateSchool'])->name('schools.activate');
    Route::post('/schools/{school}/suspend', [SuperAdminController::class, 'suspendSchool'])->name('schools.suspend');
    Route::post('/schools/{school}/payment', [SuperAdminController::class, 'recordPayment'])->name('schools.payment');
    Route::get('/payments', [SuperAdminController::class, 'payments'])->name('payments');
    Route::post('/schools/{school}/impersonate', [SuperAdminController::class, 'impersonate'])->name('schools.impersonate');
    Route::get('/exit-impersonate', [SuperAdminController::class, 'exitImpersonate'])->name('exit-impersonate');
});

// ═══════════════════════════════════════════
// SCHOOL LANDING PAGE (public)
// ═══════════════════════════════════════════
Route::get('/s/{code}', [SchoolLandingController::class, 'show'])->name('school.landing');
Route::post('/s/{code}/enquiry', [SchoolLandingController::class, 'enquiry'])->name('school.enquiry');

// Landing page settings (admin)
Route::middleware(['auth', 'role:super_admin,admin'])->group(function () {
    Route::get('/school/landing-settings', [SchoolLandingController::class, 'settings'])->name('school.landing.settings');
    Route::post('/school/landing-settings', [SchoolLandingController::class, 'saveSettings'])->name('school.landing.save');
});

// ═══════════════════════════════════════════
// WHATSAPP INTEGRATION
// ═══════════════════════════════════════════
Route::middleware(['auth'])->group(function () {
    // Settings (admin only)
    Route::middleware('role:super_admin,admin')->group(function () {
        Route::get('/whatsapp/settings', [WhatsappController::class, 'settings'])->name('whatsapp.settings');
        Route::post('/whatsapp/settings', [WhatsappController::class, 'saveSettings'])->name('whatsapp.save-settings');
        Route::post('/whatsapp/test-api', [WhatsappController::class, 'testApi'])->name('whatsapp.test-api');
    });

    // Send actions (admin + teacher)
    Route::middleware('role:super_admin,admin,teacher')->group(function () {
        Route::post('/whatsapp/send-fee-reminder', [WhatsappController::class, 'sendFeeReminder'])->name('whatsapp.send-fee-reminder');
        Route::post('/whatsapp/send-notice', [WhatsappController::class, 'sendNotice'])->name('whatsapp.send-notice');
        Route::post('/whatsapp/send-due-reminder', [WhatsappController::class, 'sendDueReminder'])->name('whatsapp.send-due-reminder');
    });

    // Log wa.me click
    Route::post('/whatsapp/log-wame', function (\Illuminate\Http\Request $request) {
        \App\Models\WhatsappLog::create([
            'school_id' => session('school_id'),
            'type' => $request->input('type', 'general'),
            'recipient_phone' => $request->input('phone', ''),
            'recipient_name' => $request->input('name', ''),
            'method' => 'wame',
            'status' => 'sent',
        ]);
        return response()->json(['ok' => true]);
    })->name('whatsapp.log-wame');
});
