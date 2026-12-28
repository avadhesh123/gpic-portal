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

    public function canManageFees(): bool { return in_array($this->role, ['super_admin', 'admin', 'manager', 'accountant']); }
    public function canManageStudents(): bool { return in_array($this->role, ['super_admin', 'admin', 'manager']); }
    public function canManageStaff(): bool { return in_array($this->role, ['super_admin', 'admin']); }
    public function canViewAttendance(): bool { return !in_array($this->role, ['parent']); }
    public function canMarkAttendance(): bool { return in_array($this->role, ['super_admin', 'admin', 'manager', 'teacher']); }

    public function staff() { return $this->hasOne(Staff::class); }
    public function student() { return $this->hasOne(Student::class); }
}
