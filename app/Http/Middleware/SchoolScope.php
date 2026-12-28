<?php
namespace App\Http\Middleware;

use App\Models\School;
use Closure;
use Illuminate\Http\Request;

class SchoolScope
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->school_id) {
            $school = School::find(auth()->user()->school_id);

            // Block access if school is suspended (super_admin bypasses)
            if ($school && !$school->is_active && auth()->user()->role !== 'super_admin') {
                auth()->logout();
                return redirect()->route('login')->withErrors([
                    'email' => 'Your school subscription is suspended. Please contact the administrator.',
                ]);
            }

            session(['school_id' => auth()->user()->school_id]);
            view()->share('currentSchool', $school);
        }
        return $next($request);
    }
}
