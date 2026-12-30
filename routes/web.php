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
use Illuminate\Support\Facades\Route;

// Debug route — remove after testing
Route::get('/debug-school', function () {
    if (!auth()->check()) return response()->json(['error' => 'not logged in']);
    $user = auth()->user();
    $school = $user->school_id ? \App\Models\School::find($user->school_id) : null;
    return response()->json([
        'user' => ['id' => $user->id, 'name' => $user->name, 'school_id' => $user->school_id, 'role' => $user->role],
        'session_school_id' => session('school_id'),
        'school' => $school ? $school->name : null,
        'columns' => [
            'staff_has_school_id' => \Illuminate\Support\Facades\Schema::hasColumn('staff', 'school_id'),
            'classes_has_school_id' => \Illuminate\Support\Facades\Schema::hasColumn('classes', 'school_id'),
            'notices_has_school_id' => \Illuminate\Support\Facades\Schema::hasColumn('notices', 'school_id'),
            'attendances_has_school_id' => \Illuminate\Support\Facades\Schema::hasColumn('attendances', 'school_id'),
        ],
    ]);
})->middleware('auth');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Students
    Route::resource('students', StudentController::class);
    Route::get('/api/sections/{classId}', [StudentController::class, 'getSections'])->name('api.sections');
    Route::get('/students-export', [StudentController::class, 'exportCsv'])->name('students.export');
    Route::get('/students-import', [StudentController::class, 'showImport'])->name('students.import');
    Route::post('/students-import', [StudentController::class, 'importCsv'])->name('students.import.store');

    // Classes & Sections
    Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
    Route::post('/classes', [ClassController::class, 'store'])->name('classes.store');
    Route::post('/classes/{classModel}/sections', [ClassController::class, 'addSection'])->name('classes.addSection');
    Route::delete('/classes/{classModel}', [ClassController::class, 'destroy'])->name('classes.destroy');

    // Attendance
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');

    // Fees
    Route::get('/fees', [FeeController::class, 'index'])->name('fees.index');
    Route::get('/fees/create', [FeeController::class, 'create'])->name('fees.create');
    Route::post('/fees', [FeeController::class, 'store'])->name('fees.store');
    Route::post('/fees/{invoice}/pay', [FeeController::class, 'collectPayment'])->name('fees.pay');
    Route::get('/fees/bulk', [FeeController::class, 'bulkCreate'])->name('fees.bulk');
    Route::post('/fees/bulk', [FeeController::class, 'bulkStore'])->name('fees.bulk.store');
    Route::get('/fees/dues', [FeeController::class, 'duesReport'])->name('fees.dues');

    // Transport
    Route::get('/transport', [TransportController::class, 'index'])->name('transport.index');
    Route::post('/transport', [TransportController::class, 'store'])->name('transport.store');
    Route::post('/transport/{route}/stops', [TransportController::class, 'addStop'])->name('transport.addStop');
    Route::delete('/transport/{route}', [TransportController::class, 'destroy'])->name('transport.destroy');
    Route::get('/api/transport-stops/{routeId}', [TransportController::class, 'getStops'])->name('api.transportStops');

    // Families (Siblings)
    Route::get('/families', [FamilyController::class, 'index'])->name('families.index');
    Route::get('/families/create', [FamilyController::class, 'create'])->name('families.create');
    Route::post('/families', [FamilyController::class, 'store'])->name('families.store');
    Route::get('/families/{family}', [FamilyController::class, 'show'])->name('families.show');
    Route::post('/families/{family}/link', [FamilyController::class, 'linkStudent'])->name('families.link');
    Route::delete('/families/{family}/unlink/{student}', [FamilyController::class, 'unlinkStudent'])->name('families.unlink');

    // Staff
    Route::resource('staff', StaffController::class)->except(['show', 'destroy']);

    // Notices
    Route::resource('notices', NoticeController::class)->except(['show', 'edit', 'update']);

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Permissions (super_admin + admin)
    Route::middleware('role:super_admin,admin')->group(function () {
        Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::put('/permissions', [PermissionController::class, 'update'])->name('permissions.update');
        Route::get('/permissions/reset', [PermissionController::class, 'reset'])->name('permissions.reset');
    });

    // ── Super Admin Panel ──
    Route::middleware('role:super_admin')->prefix('superadmin')->name('superadmin.')->group(function () {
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
    });
});
