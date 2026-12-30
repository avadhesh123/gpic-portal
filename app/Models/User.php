<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'role', 'school_id', 'is_active'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_active' => 'boolean'];
    }

    public function school() { return $this->belongsTo(School::class); }

    public function isSuperAdmin(): bool { return $this->role === 'super_admin'; }
    public function isAdmin(): bool { return in_array($this->role, ['admin', 'super_admin']); }
    public function isManager(): bool { return in_array($this->role, ['admin', 'super_admin', 'manager']); }
    public function isAccountant(): bool { return in_array($this->role, ['admin', 'super_admin', 'manager', 'accountant']); }
    public function isTeacher(): bool { return $this->role === 'teacher'; }
    public function isStudent(): bool { return $this->role === 'student'; }
    public function isParent(): bool { return $this->role === 'parent'; }

    // Permission-based access (reads from role_permissions table)
    public function hasPermission(string $module, string $action = 'can_view'): bool
    {
        return RolePermission::hasAccess(
            $this->school_id ?? session('school_id', 0),
            $this->role,
            $module,
            $action
        );
    }

    public function canView(string $module): bool { return $this->hasPermission($module, 'can_view'); }
    public function canCreate(string $module): bool { return $this->hasPermission($module, 'can_create'); }
    public function canEdit(string $module): bool { return $this->hasPermission($module, 'can_edit'); }
    public function canDelete(string $module): bool { return $this->hasPermission($module, 'can_delete'); }

    // Legacy helpers (kept for backward compatibility)
    public function canManageFees(): bool { return $this->canView('fees'); }
    public function canManageStudents(): bool { return $this->canView('students'); }
    public function canManageStaff(): bool { return $this->canView('staff'); }
    public function canViewAttendance(): bool { return $this->canView('attendance'); }
    public function canMarkAttendance(): bool { return $this->hasPermission('attendance', 'can_create'); }

    public function staff() { return $this->hasOne(Staff::class); }
    public function student() { return $this->hasOne(Student::class); }
}
