<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    protected $fillable = [
        'school_id', 'role', 'module',
        'can_view', 'can_create', 'can_edit', 'can_delete',
    ];

    protected $casts = [
        'can_view'   => 'boolean',
        'can_create' => 'boolean',
        'can_edit'   => 'boolean',
        'can_delete' => 'boolean',
    ];

    // Get all modules list
    public static function allModules(): array
    {
        return [
            'dashboard'         => 'Dashboard',
            'students'          => 'Students',
            'families'          => 'Families / Siblings',
            'attendance'        => 'Attendance',
            'classes'           => 'Classes & Sections',
            'fees'              => 'Fee Collection',
            'fee_bulk'          => 'Bulk Invoice',
            'fee_dues'          => 'Dues Report',
            'transport'         => 'Transport Routes',
            'staff'             => 'Staff Directory',
            'notices'           => 'Notices',
            'settings'          => 'School Settings',
            'academic_sessions' => 'Academic Sessions',
            'exams'             => 'Exams & Results',
            'timetable'         => 'Timetable',
            'question_bank'     => 'Question Bank',
            'papers'            => 'Question Papers',
        ];
    }

    // Get all manageable roles
    public static function allRoles(): array
    {
        return ['admin', 'manager', 'accountant', 'teacher', 'student'];
    }

    // Check if a role has permission for a module+action in a school
    public static function hasAccess(int $schoolId, string $role, string $module, string $action = 'can_view'): bool
    {
        // Super admin always has full access
        if ($role === 'super_admin') {
            return true;
        }

        $perm = self::where('school_id', $schoolId)
            ->where('role', $role)
            ->where('module', $module)
            ->first();

        return $perm ? (bool) $perm->{$action} : false;
    }

    // Get all permissions for a school+role (cached per request)
    public static function getPermissions(int $schoolId, string $role): array
    {
        static $cache = [];
        $key = "{$schoolId}_{$role}";

        if (!isset($cache[$key])) {
            $cache[$key] = self::where('school_id', $schoolId)
                ->where('role', $role)
                ->get()
                ->keyBy('module')
                ->toArray();
        }

        return $cache[$key];
    }

    // Get viewable modules for sidebar
    public static function viewableModules(int $schoolId, string $role): array
    {
        if ($role === 'super_admin') {
            return array_keys(self::allModules());
        }

        return self::where('school_id', $schoolId)
            ->where('role', $role)
            ->where('can_view', true)
            ->pluck('module')
            ->toArray();
    }
}
