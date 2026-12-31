<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    // Own password change form
    public function changeForm()
    {
        return view('password.change');
    }

    // Own password change
    public function change(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password changed successfully!');
    }

    // Admin/Super admin reset password of another user
    public function resetForm(User $user)
    {
        $authUser = auth()->user();

        // Super admin can reset anyone
        if ($authUser->role === 'super_admin') {
            return view('password.reset', compact('user'));
        }

        // Admin can reset staff and students only
        if ($authUser->role === 'admin' && in_array($user->role, ['teacher', 'staff', 'student', 'parent'])) {
            return view('password.reset', compact('user'));
        }

        abort(403, 'You do not have permission to reset this user\'s password.');
    }

    public function reset(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $authUser = auth()->user();

        // Permission check
        if ($authUser->role === 'super_admin') {
            // allowed
        } elseif ($authUser->role === 'admin' && in_array($user->role, ['teacher', 'staff', 'student', 'parent'])) {
            // allowed
        } else {
            abort(403);
        }

        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', "Password reset for {$user->name} successfully!");
    }
}
