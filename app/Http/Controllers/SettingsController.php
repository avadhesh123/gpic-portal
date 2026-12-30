<?php
namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        try {
            $settings = DB::table('settings')->pluck('value', 'key')->toArray();
        } catch (\Exception $e) {
            $settings = [];
        }
        $school = School::find(session('school_id'));
        return view('settings.index', compact('settings', 'school'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'school_logo' => 'nullable|image|max:2048',
            'name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'principal_name' => 'nullable|string|max:255',
        ]);

        $school = School::find(session('school_id'));

        if ($school) {
            // Handle logo upload
            if ($request->hasFile('school_logo')) {
                $path = $request->file('school_logo')->store('logos', 'public');
                $school->logo = $path;
            }

            // Update school fields
            $school->name = $request->input('name', $school->name);
            $school->address = $request->input('address', $school->address);
            $school->city = $request->input('city', $school->city);
            $school->state = $request->input('state', $school->state);
            $school->phone = $request->input('phone', $school->phone);
            $school->email = $request->input('email', $school->email);
            $school->principal_name = $request->input('principal_name', $school->principal_name);
            $school->save();
        }

        // Save academic session to settings
        if ($request->has('current_session')) {
            DB::table('settings')->updateOrInsert(
                ['key' => 'current_session'],
                ['value' => $request->input('current_session')]
            );
        }

        return back()->with('success', 'Settings saved!');
    }
}
