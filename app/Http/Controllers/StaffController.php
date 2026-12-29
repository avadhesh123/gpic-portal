<?php
namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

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
            'phone' => 'required|string',
        ]);

        $schoolId = session('school_id');
        Staff::create([
            'school_id' => $schoolId,
            'name' => $request->name,
            'father_name' => $request->father_name,
            'gender' => $request->gender ?? 'male',
            'designation' => $request->designation,
            'qualification' => $request->qualification,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'salary' => $request->salary ?? 0,
            'employee_id' => 'EMP-' . $schoolId . '-' . str_pad(Staff::where('school_id', $schoolId)->count() + 1, 4, '0', STR_PAD_LEFT),
            'is_active' => true,
            'joining_date' => $request->joining_date ?? now(),
        ]);
        return redirect()->route('staff.index')->with('success', 'Staff member added!');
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
        return redirect()->route('staff.index')->with('success', 'Staff updated!');
    }
}
