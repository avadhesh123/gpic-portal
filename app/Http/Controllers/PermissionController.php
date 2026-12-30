<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RolePermission;
use App\Models\School;

class PermissionController extends Controller
{
    /**
     * Show permission matrix for the current school (admin)
     * or a selected school (super_admin)
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->role === 'super_admin') {
            $schools = School::where('is_active', true)->orderBy('name')->get();
            $schoolId = $request->get('school_id', $schools->first()->id ?? 1);
        } else {
            $schools = collect();
            $schoolId = session('school_id');
        }

        $school = School::find($schoolId);
        $modules = RolePermission::allModules();
        $roles = RolePermission::allRoles();

        // Get existing permissions
        $permissions = RolePermission::where('school_id', $schoolId)
            ->get()
            ->groupBy('role');

        // Build matrix: role => module => [can_view, can_create, can_edit, can_delete]
        $matrix = [];
        foreach ($roles as $role) {
            foreach ($modules as $key => $label) {
                $perm = ($permissions[$role] ?? collect())->firstWhere('module', $key);
                $matrix[$role][$key] = [
                    'can_view'   => $perm ? $perm->can_view : false,
                    'can_create' => $perm ? $perm->can_create : false,
                    'can_edit'   => $perm ? $perm->can_edit : false,
                    'can_delete' => $perm ? $perm->can_delete : false,
                ];
            }
        }

        return view('permissions.index', compact('schools', 'school', 'schoolId', 'modules', 'roles', 'matrix'));
    }

    /**
     * Save permission matrix
     */
    public function update(Request $request)
    {
        $user = auth()->user();
        $schoolId = $request->input('school_id');

        // Only super_admin can change any school, admin can change own school
        if ($user->role !== 'super_admin' && $schoolId != session('school_id')) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        // Admin cannot modify their own role's permissions
        $roles = RolePermission::allRoles();
        $modules = array_keys(RolePermission::allModules());
        $perms = $request->input('perm', []);

        foreach ($roles as $role) {
            // Admin cannot edit admin permissions (only super_admin can)
            if ($role === 'admin' && $user->role !== 'super_admin') {
                continue;
            }

            foreach ($modules as $module) {
                RolePermission::updateOrCreate(
                    ['school_id' => $schoolId, 'role' => $role, 'module' => $module],
                    [
                        'can_view'   => isset($perms[$role][$module]['view']),
                        'can_create' => isset($perms[$role][$module]['create']),
                        'can_edit'   => isset($perms[$role][$module]['edit']),
                        'can_delete' => isset($perms[$role][$module]['delete']),
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Permissions updated successfully!');
    }

    /**
     * Reset permissions to defaults for a school
     */
    public function reset(Request $request)
    {
        $schoolId = $request->input('school_id');
        $user = auth()->user();

        if ($user->role !== 'super_admin' && $schoolId != session('school_id')) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        // Delete all and re-run the defaults
        RolePermission::where('school_id', $schoolId)->delete();

        // Re-run migration seeder logic
        $defaults = $this->getDefaults();
        foreach ($defaults as $role => $perms) {
            foreach ($perms as $module => $actions) {
                RolePermission::create([
                    'school_id'  => $schoolId,
                    'role'       => $role,
                    'module'     => $module,
                    'can_view'   => $actions[0],
                    'can_create' => $actions[1],
                    'can_edit'   => $actions[2],
                    'can_delete' => $actions[3],
                ]);
            }
        }

        return redirect()->back()->with('success', 'Permissions reset to defaults!');
    }

    private function getDefaults(): array
    {
        return [
            'admin' => [
                'dashboard' => [true,true,true,true], 'students' => [true,true,true,true],
                'families' => [true,true,true,true], 'attendance' => [true,true,true,false],
                'classes' => [true,true,true,true], 'fees' => [true,true,true,true],
                'fee_bulk' => [true,true,false,false], 'fee_dues' => [true,false,false,false],
                'transport' => [true,true,true,true], 'staff' => [true,true,true,true],
                'notices' => [true,true,true,true], 'settings' => [true,false,true,false],
                'academic_sessions' => [true,true,true,true], 'exams' => [true,true,true,true],
            ],
            'manager' => [
                'dashboard' => [true,false,false,false], 'students' => [true,true,true,false],
                'families' => [true,true,true,false], 'attendance' => [true,true,true,false],
                'classes' => [true,true,true,false], 'fees' => [true,true,true,false],
                'fee_bulk' => [true,true,false,false], 'fee_dues' => [true,false,false,false],
                'transport' => [true,true,true,false], 'staff' => [true,false,false,false],
                'notices' => [true,true,true,false], 'settings' => [false,false,false,false],
                'academic_sessions' => [true,true,true,false], 'exams' => [true,true,true,false],
            ],
            'accountant' => [
                'dashboard' => [true,false,false,false], 'students' => [true,false,false,false],
                'families' => [false,false,false,false], 'attendance' => [false,false,false,false],
                'classes' => [true,false,false,false], 'fees' => [true,true,true,false],
                'fee_bulk' => [true,true,false,false], 'fee_dues' => [true,false,false,false],
                'transport' => [true,false,false,false], 'staff' => [false,false,false,false],
                'notices' => [true,false,false,false], 'settings' => [false,false,false,false],
                'academic_sessions' => [false,false,false,false], 'exams' => [false,false,false,false],
            ],
            'teacher' => [
                'dashboard' => [true,false,false,false], 'students' => [true,false,false,false],
                'families' => [false,false,false,false], 'attendance' => [true,true,true,false],
                'classes' => [true,false,false,false], 'fees' => [false,false,false,false],
                'fee_bulk' => [false,false,false,false], 'fee_dues' => [false,false,false,false],
                'transport' => [false,false,false,false], 'staff' => [false,false,false,false],
                'notices' => [true,false,false,false], 'settings' => [false,false,false,false],
                'academic_sessions' => [false,false,false,false], 'exams' => [true,true,true,false],
            ],
            'student' => [
                'dashboard' => [true,false,false,false], 'students' => [false,false,false,false],
                'families' => [false,false,false,false], 'attendance' => [true,false,false,false],
                'classes' => [false,false,false,false], 'fees' => [true,false,false,false],
                'fee_bulk' => [false,false,false,false], 'fee_dues' => [false,false,false,false],
                'transport' => [false,false,false,false], 'staff' => [false,false,false,false],
                'notices' => [true,false,false,false], 'settings' => [false,false,false,false],
                'academic_sessions' => [false,false,false,false], 'exams' => [true,false,false,false],
            ],
        ];
    }
}
