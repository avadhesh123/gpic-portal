<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\Notice;
use Illuminate\Http\Request;

class SchoolLandingController extends Controller
{
    /**
     * Public landing page for a school
     */
    public function show(string $code)
    {
        $school = School::where('code', $code)->where('landing_active', true)->firstOrFail();

        // Get public notices (latest 5)
        $notices = Notice::where('school_id', $school->id)
            ->where('target', 'all')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Parse facilities
        $facilities = $school->facilities ? json_decode($school->facilities, true) : [];

        // Student & teacher count for stats
        $studentCount = \App\Models\Student::where('school_id', $school->id)->count();
        $teacherCount = \App\Models\User::where('school_id', $school->id)
            ->where('role', 'teacher')->count();

        return view('school.landing', compact('school', 'notices', 'facilities', 'studentCount', 'teacherCount'));
    }

    /**
     * Admission enquiry form submission
     */
    public function enquiry(Request $request, string $code)
    {
        $school = School::where('code', $code)->firstOrFail();

        $request->validate([
            'student_name' => 'required|string|max:100',
            'guardian_name' => 'required|string|max:100',
            'phone' => 'required|string|max:15',
            'class_seeking' => 'required|string|max:20',
            'message' => 'nullable|string|max:500',
        ]);

        \DB::table('admission_enquiries')->insert([
            'school_id' => $school->id,
            'student_name' => $request->student_name,
            'guardian_name' => $request->guardian_name,
            'phone' => $request->phone,
            'class_seeking' => $request->class_seeking,
            'message' => $request->message,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('enquiry_success', 'Thank you! Your enquiry has been submitted. The school will contact you soon.');
    }

    /**
     * Landing page settings (admin)
     */
    public function settings()
    {
        $schoolId = session('school_id');
        $school = School::findOrFail($schoolId);
        return view('school.landing-settings', compact('school'));
    }

    /**
     * Save landing page settings
     */
    public function saveSettings(Request $request)
    {
        $schoolId = session('school_id');
        $school = School::findOrFail($schoolId);

        $request->validate([
            'principal_name' => 'nullable|string|max:100',
            'principal_message' => 'nullable|string|max:1000',
            'principal_photo' => 'nullable|image|max:1024',
            'about' => 'nullable|string|max:2000',
            'website' => 'nullable|url|max:255',
            'facebook' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'established_year' => 'nullable|string|max:4',
            'facilities' => 'nullable|string',
            'landing_theme' => 'required|in:default,blue,green,red',
        ]);

        $data = $request->only([
            'principal_name', 'principal_message', 'about',
            'website', 'facebook', 'youtube', 'instagram',
            'established_year', 'landing_theme',
        ]);

        $data['landing_active'] = $request->boolean('landing_active');

        // Handle facilities as JSON
        if ($request->facilities) {
            $data['facilities'] = json_encode(
                array_filter(array_map('trim', explode(',', $request->facilities)))
            );
        }

        // Handle principal photo upload
        if ($request->hasFile('principal_photo')) {
            $path = $request->file('principal_photo')->store('schools/principal', 'public');
            $data['principal_photo'] = $path;
        }

        $school->update($data);

        return back()->with('success', 'Landing page settings saved. View your page: ' . route('school.landing', $school->code));
    }
}
