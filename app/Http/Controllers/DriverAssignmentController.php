<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Libraries\Core\File;
use Illuminate\Pagination\Paginator;
use App\Models\DriverAssignment;
use App\Models\Booking;
use App\Models\Driver;

class DriverAssignmentController extends Controller
{
    public function index()
    {
        $assignments = DriverAssignment::with(['driver', 'booking'])->get();
        return view('driver_assignments.index', compact('assignments'));
    }

    public function create()
    {
        $drivers = Driver::where('is_available', true)->get();
        $bookings = Booking::all();
        return view('driver_assignments.create', compact('drivers', 'bookings'));
    }

   public function store(Request $request)
    {
    $request->validate([
        'driver_id' => 'required|exists:drivers,id',
        'booking_id' => 'required|exists:bookings,id',
        'amount' => 'required|numeric|min:0',
    ]);


    $assignment = DriverAssignment::create([
        'driver_id' => $request->driver_id,
        'booking_id' => $request->booking_id,
    ]);

    
    Booking::where('id', $request->booking_id)
        ->update(['driver_id' => $request->driver_id]);


    DB::table('driver_payments')->insert([
        'driver_id' => $request->driver_id,
        'assignment_id' => $assignment->id,
        'amount' => $request->amount,
        'paid_at' => now(),
    ]);

    return redirect()->route('driver-assignments.index')->with('success', 'Driver assigned and paid successfully');
    }

    public function show($id)
    {
        $assignment = DriverAssignment::with(['driver', 'booking'])->findOrFail($id);
        return view('driver_assignments.show', compact('assignment'));
    }

    public function edit($id)
    {
        $assignment = DriverAssignment::findOrFail($id);
        $drivers = Driver::where('is_available', true)->get();
        $bookings = Booking::all();
        return view('driver_assignments.edit', compact('assignment', 'drivers', 'bookings'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'booking_id' => 'required|exists:bookings,id',
        ]);

        // 1. Update driver assignment
        $assignment = DriverAssignment::findOrFail($id);
        $assignment->update($request->all());

        // 2. Update bookings table with new driver_id
        Booking::where('id', $request->booking_id)
            ->update(['driver_id' => $request->driver_id]);

        return redirect()->route('driver-assignments.index')->with('success', 'Driver assignment updated successfully');
    }

    public function destroy($id)
    {
        $assignment = DriverAssignment::findOrFail($id);
        $assignment->delete();

        return redirect()->route('driver-assignments.index')->with('success', 'Driver assignment deleted successfully');
    }
}
