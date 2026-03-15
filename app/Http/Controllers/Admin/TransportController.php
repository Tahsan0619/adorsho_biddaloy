<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{TransportRoute, StudentTransport, Student, AcademicYear};
use Illuminate\Http\Request;

class TransportController extends Controller
{
    public function routes()
    {
        $routes = TransportRoute::withCount('studentTransports')->get();
        return view('admin.transport.routes', compact('routes'));
    }

    public function storeRoute(Request $request)
    {
        $validated = $request->validate([
            'route_name' => 'required|string|max:100',
            'vehicle_number' => 'nullable|string|max:30',
            'driver_name' => 'nullable|string|max:100',
            'driver_phone' => 'nullable|string|max:20',
            'monthly_fee' => 'nullable|numeric|min:0',
            'stops' => 'nullable|string',
        ]);

        if (isset($validated['stops'])) {
            $validated['stops'] = array_map('trim', explode(',', $validated['stops']));
        }

        TransportRoute::create($validated);
        return redirect()->route('admin.transport.routes')->with('success', 'Route added.');
    }

    public function assignments()
    {
        $assignments = StudentTransport::with('student', 'route', 'academicYear')->paginate(20);
        $routes = TransportRoute::all();
        $students = Student::where('status', 'active')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        return view('admin.transport.assignments', compact('assignments', 'routes', 'students', 'academicYears'));
    }

    public function storeAssignment(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'route_id' => 'required|exists:transport_routes,id',
            'pickup_stop' => 'nullable|string|max:100',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);
        StudentTransport::create($validated);
        return redirect()->route('admin.transport.assignments')->with('success', 'Transport assigned.');
    }

    public function destroyRoute(TransportRoute $route)
    {
        $route->delete();
        return redirect()->route('admin.transport.routes')->with('success', 'Route deleted.');
    }

    public function destroyAssignment(StudentTransport $transport)
    {
        $transport->delete();
        return redirect()->route('admin.transport.assignments')->with('success', 'Assignment removed.');
    }
}
