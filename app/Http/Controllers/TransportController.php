<?php
namespace App\Http\Controllers;

use App\Models\TransportRoute;
use App\Models\TransportStop;
use Illuminate\Http\Request;

class TransportController extends Controller
{
    public function index()
    {
        $schoolId = session('school_id');
        $routes = TransportRoute::where('school_id', $schoolId)
            ->with('stops')
            ->withCount('students')
            ->get();
        return view('transport.index', compact('routes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'route_name' => 'required|string|max:255',
        ]);

        TransportRoute::create([
            'school_id' => session('school_id'),
            'route_name' => $request->route_name,
            'vehicle_number' => $request->vehicle_number,
            'driver_name' => $request->driver_name,
            'driver_phone' => $request->driver_phone,
            'is_active' => true,
        ]);

        return back()->with('success', 'Transport route added!');
    }

    public function addStop(Request $request, TransportRoute $route)
    {
        $request->validate([
            'stop_name' => 'required|string',
            'monthly_fee' => 'required|numeric|min:0',
        ]);

        TransportStop::create([
            'transport_route_id' => $route->id,
            'stop_name' => $request->stop_name,
            'stop_order' => $route->stops()->count() + 1,
            'monthly_fee' => $request->monthly_fee,
            'pickup_time' => $request->pickup_time,
            'drop_time' => $request->drop_time,
        ]);

        return back()->with('success', 'Stop added!');
    }

    public function destroy(TransportRoute $route)
    {
        if ($route->students()->count() > 0) {
            return back()->with('error', 'Cannot delete route with assigned students.');
        }
        $route->stops()->delete();
        $route->delete();
        return back()->with('success', 'Route deleted.');
    }

    // API: get stops for a route
    public function getStops($routeId)
    {
        $stops = TransportStop::where('transport_route_id', $routeId)->orderBy('stop_order')->get(['id', 'stop_name', 'monthly_fee']);
        return response()->json($stops);
    }
}
