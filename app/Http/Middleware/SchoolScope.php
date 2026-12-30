<?php
namespace App\Http\Middleware;

use App\Models\School;
use App\Models\RolePermission;
use Closure;
use Illuminate\Http\Request;

class SchoolScope
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->school_id) {
            $user = auth()->user();
            $school = School::find($user->school_id);

            // Block access if school is suspended (super_admin bypasses)
            if ($school && !$school->is_active && $user->role !== 'super_admin') {
                auth()->logout();
                return redirect()->route('login')->withErrors([
                    'email' => 'Your school subscription is suspended. Please contact the administrator.',
                ]);
            }

            session(['school_id' => $user->school_id]);
            view()->share('currentSchool', $school);

            // Share viewable modules for sidebar
            $viewableModules = RolePermission::viewableModules($user->school_id, $user->role);
            view()->share('viewableModules', $viewableModules);
        }
        return $next($request);
    }
}
