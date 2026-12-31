<?php
namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use App\Models\Student;
use App\Models\Staff;
use App\Models\SubscriptionPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SuperAdminController extends Controller
{
    // ── Dashboard ──
    public function dashboard()
    {
        $stats = [
            'total_schools' => School::count(),
            'active_schools' => School::where('is_active', true)->count(),
            'suspended_schools' => School::where('is_active', false)->count(),
            'total_students' => Student::count(),
            'total_staff' => Staff::count(),
            'total_revenue' => SubscriptionPayment::where('status', 'paid')->sum('amount'),
            'pending_payments' => SubscriptionPayment::where('status', 'pending')->sum('amount'),
        ];
        $recentSchools = School::withCount('students', 'users')->orderByDesc('created_at')->limit(10)->get();
        $pendingPayments = SubscriptionPayment::with('school')->where('status', 'pending')->orderByDesc('created_at')->limit(10)->get();
        return view('superadmin.dashboard', compact('stats', 'recentSchools', 'pendingPayments'));
    }

    // ── Schools List ──
    public function schools(Request $request)
    {
        $query = School::withCount('students', 'users');
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'ilike', "%{$request->search}%")
                  ->orWhere('code', 'ilike', "%{$request->search}%")
                  ->orWhere('city', 'ilike', "%{$request->search}%");
            });
        }
        if ($request->status === 'active') $query->where('is_active', true);
        if ($request->status === 'suspended') $query->where('is_active', false);
        $schools = $query->orderByDesc('created_at')->paginate(20);
        return view('superadmin.schools', compact('schools'));
    }

    // ── Create School Form ──
    public function createSchool()
    {
        return view('superadmin.school-create');
    }

    // ── Store School + Admin User ──
    public function storeSchool(Request $request)
    {
        $request->validate([
            'school_name' => 'required|string|max:255',
            'school_code' => 'required|string|max:50|unique:schools,code',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'principal_name' => 'nullable|string|max:255',
            'board' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'plan' => 'required|in:basic,standard,premium',
            'yearly_fee' => 'required|numeric|min:0',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'admin_password' => 'required|string|min:6',
            'payment_received' => 'nullable|boolean',
            'payment_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|max:100',
            'payment_reference' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            // Create school
            $school = School::create([
                'name' => $request->school_name,
                'code' => $request->school_code,
                'city' => $request->city,
                'state' => $request->state,
                'phone' => $request->phone,
                'email' => $request->email,
                'principal_name' => $request->principal_name,
                'board' => $request->board,
                'address' => $request->address,
                'plan' => $request->plan,
                'yearly_fee' => $request->yearly_fee,
                'subscription_start' => $request->payment_received ? now() : null,
                'subscription_end' => $request->payment_received ? now()->addYear() : null,
                'is_active' => $request->payment_received ? true : false,
            ]);

            // Create admin user for school
            User::create([
                'name' => $request->admin_name,
                'email' => $request->admin_email,
                'password' => Hash::make($request->admin_password),
                'school_id' => $school->id,
                'role' => 'admin',
            ]);

            // Record payment if received
            if ($request->payment_received && $request->payment_amount > 0) {
                SubscriptionPayment::create([
                    'school_id' => $school->id,
                    'amount' => $request->payment_amount,
                    'payment_date' => now(),
                    'payment_method' => $request->payment_method ?? 'cash',
                    'reference_no' => $request->payment_reference,
                    'period_start' => now(),
                    'period_end' => now()->addYear(),
                    'status' => 'paid',
                    'notes' => 'Initial subscription payment',
                ]);
            }
        });

        return redirect()->route('superadmin.schools')->with('success', 'School created with admin user successfully!');
    }

    // ── Edit School Form ──
    public function editSchool(School $school)
    {
        return view('superadmin.school-edit', compact('school'));
    }

    // ── Update School ──
    public function updateSchool(Request $request, School $school)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:schools,code,' . $school->id,
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'principal_name' => 'nullable|string|max:255',
            'board' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'plan' => 'required|in:basic,standard,premium',
            'yearly_fee' => 'required|numeric|min:0',
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only([
            'name', 'code', 'city', 'state', 'phone', 'email',
            'principal_name', 'board', 'address', 'plan', 'yearly_fee',
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = 'school_' . $school->id . '_logo.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/logos'), $filename);
            $data['logo'] = 'images/logos/' . $filename;
        }

        $school->update($data);

        return redirect()->route('superadmin.schools.show', $school)->with('success', 'School info updated!');
    }

    // ── School Detail ──
    public function showSchool(School $school)
    {
        $school->load(['users', 'students', 'classes']);
        $admin = $school->users()->where('role', 'admin')->first();
        $payments = SubscriptionPayment::where('school_id', $school->id)->orderByDesc('payment_date')->get();
        $stats = [
            'students' => $school->students()->count(),
            'staff' => Staff::where('school_id', $school->id)->count(),
            'classes' => $school->classes()->count(),
            'users' => $school->users()->count(),
        ];
        return view('superadmin.school-show', compact('school', 'admin', 'payments', 'stats'));
    }

    // ── Activate School ──
    public function activateSchool(School $school)
    {
        $school->update([
            'is_active' => true,
            'subscription_start' => $school->subscription_start ?? now(),
            'subscription_end' => now()->addYear(),
        ]);
        return back()->with('success', "'{$school->name}' activated for 1 year!");
    }

    // ── Suspend School ──
    public function suspendSchool(School $school)
    {
        $school->update(['is_active' => false]);
        return back()->with('success', "'{$school->name}' suspended. Their users cannot access the portal.");
    }

    // ── Record Payment ──
    public function recordPayment(Request $request, School $school)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|string|max:100',
            'payment_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        SubscriptionPayment::create([
            'school_id' => $school->id,
            'amount' => $request->amount,
            'payment_date' => now(),
            'payment_method' => $request->payment_method,
            'reference_no' => $request->payment_reference,
            'period_start' => $school->subscription_end ?? now(),
            'period_end' => ($school->subscription_end ?? now())->copy()->addYear(),
            'status' => 'paid',
            'notes' => $request->notes,
        ]);

        // Extend subscription
        $school->update([
            'is_active' => true,
            'subscription_start' => $school->subscription_start ?? now(),
            'subscription_end' => ($school->subscription_end ?? now())->copy()->addYear(),
        ]);

        return back()->with('success', "Payment of ₹" . number_format($request->amount) . " recorded. Subscription extended!");
    }

    // ── Payments List ──
    public function payments(Request $request)
    {
        $query = SubscriptionPayment::with('school');
        if ($request->status) $query->where('status', $request->status);
        $payments = $query->orderByDesc('payment_date')->paginate(30);
        $totalReceived = SubscriptionPayment::where('status', 'paid')->sum('amount');
        return view('superadmin.payments', compact('payments', 'totalReceived'));
    }

    // ── Impersonate School ──
    public function impersonate(School $school)
    {
        // Store super admin flag so we can show exit banner
        session([
            'school_id' => $school->id,
            'school_name' => $school->name,
            'impersonating' => true,
            'impersonate_school_name' => $school->name,
        ]);

        return redirect()->route('dashboard')->with('success', 'Logged in as ' . $school->name);
    }

    public function exitImpersonate()
    {
        session()->forget(['school_id', 'school_name', 'impersonating', 'impersonate_school_name']);
        return redirect()->route('superadmin.dashboard')->with('success', 'Returned to Super Admin panel.');
    }
}
