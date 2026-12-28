<?php
namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = DB::table('settings')->pluck('value', 'key')->toArray();
        $school = School::find(session('school_id'));
        return view('settings.index', compact('settings', 'school'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'school_logo' => 'nullable|image|max:2048',
        ]);

        // Handle logo upload
        if ($request->hasFile('school_logo')) {
            $school = School::find(session('school_id'));
            if ($school) {
                $file = $request->file('school_logo');
                $filename = 'school_' . $school->id . '_logo.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/logos'), $filename);
                $school->update(['logo' => 'images/logos/' . $filename]);
                DB::table('settings')->updateOrInsert(['key' => 'school_logo'], ['value' => 'images/logos/' . $filename]);
            }
        }

        foreach ($request->except('_token', 'school_logo') as $key => $value) {
            DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $value ?? '']);
        }
        return back()->with('success', 'Settings saved!');
    }
}
