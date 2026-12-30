<?php
namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        $schoolId = session('school_id');
        $staff = Staff::where('school_id', $schoolId)->where('is_active', true)->orderBy('name')->get();
        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string',
            'phone' => 'required|string|unique:staff,phone',
        ]);

        $schoolId = session('school_id');

        // Map designation to role
        $roleMap = [
            'principal' => 'admin',
            'vice_principal' => 'manager',
            'manager' => 'manager',
            'accountant' => 'accountant',
            'clerk' => 'accountant',
        ];
        $role = $roleMap[strtolower($request->designation)] ?? 'teacher';

        // Auto-create user account (phone = username & password)
        // Skip if user with this phone already exists
        $user = User::where('email', $request->phone)->first();
        if (!$user) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->phone,
                'phone' => $request->phone,
                'password' => Hash::make($request->phone),
                'role' => $role,
                'school_id' => $schoolId,
                'is_active' => true,
            ]);
        }

        Staff::create([
            'school_id' => $schoolId,
            'user_id' => $user->id,
            'name' => $request->name,
            'father_name' => $request->father_name,
            'gender' => $request->gender ?? 'male',
            'designation' => $request->designation,
            'qualification' => $request->qualification,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'salary' => $request->salary ?? 0,
            'employee_id' => 'EMP-' . $schoolId . '-' . str_pad((Staff::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT),
            'is_active' => true,
            'joining_date' => $request->joining_date ?? now(),
        ]);

        return redirect()->route('staff.index')->with('success', "Staff added! Login: {$request->phone} / Password: {$request->phone}");
    }

    public function edit(Staff $staff)
    {
        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string',
        ]);
        $staff->update([
            'name' => $request->name,
            'father_name' => $request->father_name,
            'designation' => $request->designation,
            'qualification' => $request->qualification,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'salary' => $request->salary ?? $staff->salary,
            'is_active' => $request->is_active ?? $staff->is_active,
        ]);

        // Update linked user name if exists
        if ($staff->user_id) {
            User::where('id', $staff->user_id)->update(['name' => $request->name]);
        }

        return redirect()->route('staff.index')->with('success', 'Staff updated!');
    }
}
