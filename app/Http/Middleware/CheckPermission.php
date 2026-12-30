<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\RolePermission;

class CheckPermission
{
    /**
     * Usage: middleware('permission:module,action')
     * Example: middleware('permission:students,can_view')
     *          middleware('permission:fees,can_create')
     */
    public function handle(Request $request, Closure $next, string $module, string $action = 'can_view')
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Super admin bypasses all checks
        if ($user->role === 'super_admin') {
            return $next($request);
        }

        $schoolId = session('school_id', $user->school_id);

        if (!RolePermission::hasAccess($schoolId, $user->role, $module, $action)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => 'You do not have permission to access this.'], 403);
            }
            return redirect()->route('dashboard')->with('error', 'You do not have permission to access that module.');
        }

        return $next($request);
    }
}
