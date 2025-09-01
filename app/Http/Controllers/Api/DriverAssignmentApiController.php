<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DriverAssignment;
use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Driver;
use App\Models\Booking;
use App\Models\DriverPayment;


class DriverAssignmentApiController extends Controller
{
    public function index()
    {
        $assignments = DriverAssignment::with(['driver', 'car'])->get();
        return response()->json($assignments);
    }

    public function show($id)
    {
        $assignment = DriverAssignment::with(['driver', 'car'])->find($id);
        if (!$assignment) {
            return response()->json(['message' => 'Assignment not found'], 404);
        }
        return response()->json($assignment);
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

    DriverPayment::create([
        'driver_id'     => $request->driver_id,
        'assignment_id' => $assignment->id,
        'amount'        => $request->amount,
        'paid_at'       => now(),
    ]);

    return response()->json(['message' => 'Success', 'assignment' => $assignment], 201);
}



 public function update(Request $request, $id)
{
    $request->validate([
        'driver_id' => 'required|exists:drivers,id',
        'booking_id' => 'required|exists:bookings,id',
    ]);

    $assignment = DriverAssignment::findOrFail($id);
    $assignment->driver_id = $request->driver_id;
    $assignment->booking_id = $request->booking_id;
    $assignment->save();

    return response()->json(['message' => 'Assignment updated successfully', 'assignment' => $assignment]);
}


    public function destroy($id)
    {
        $assignment = DriverAssignment::find($id);
        if (!$assignment) {
            return response()->json(['message' => 'Assignment not found'], 404);
        }

        $assignment->delete();
        return response()->json(['message' => 'Assignment deleted successfully']);
    }
}
