<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SchoolScope
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->school_id) {
            // Store school_id in session for easy access
            session(['school_id' => auth()->user()->school_id]);
        }
        return $next($request);
    }
}
