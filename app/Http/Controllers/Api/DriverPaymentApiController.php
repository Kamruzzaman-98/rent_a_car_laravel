<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DriverPayment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DriverPaymentApiController extends Controller
{
   public function index()
    {
    $payments = DB::table('driver_payments')
        ->join('drivers', 'driver_payments.driver_id', '=', 'drivers.id')
        ->join('driver_assignments', 'driver_payments.assignment_id', '=', 'driver_assignments.id')
        ->join('bookings', 'driver_assignments.booking_id', '=', 'bookings.id')
        ->select(
            'driver_payments.id',
            'drivers.name as driver_name',
            'driver_assignments.id as assignment_id',
            'bookings.id as booking_id',
            'driver_payments.amount',
            'driver_payments.paid_at as payment_date'
        )
        ->get();

    return response()->json($payments);
    }

  public function show($id)
    {
    $payment = DB::table('driver_payments')
        ->join('drivers', 'driver_payments.driver_id', '=', 'drivers.id')
        ->join('driver_assignments', 'driver_payments.assignment_id', '=', 'driver_assignments.id')
        ->join('bookings', 'driver_assignments.booking_id', '=', 'bookings.id')
        ->select(
            'driver_payments.id',
            'driver_payments.amount',
            'driver_payments.paid_at as payment_date',
            'drivers.name as driver_name',
             'driver_assignments.id as assignment_id',
            'bookings.id as booking_id'
        )
        ->where('driver_payments.id', $id)
        ->first();

    return response()->json($payment);
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'driver_id' => 'required|integer',
            'payment_date' => 'required|date',
            'amount' => 'required|numeric',
            'note' => 'nullable|string',
        ]);

        $payment = DriverPayment::create($validated);
        return response()->json($payment, 201);
    }


    public function update(Request $request, $id)
    {
    $request->validate([
        'amount' => 'required|numeric|min:0',
    ]);

    $payment = DriverPayment::findOrFail($id);
    $payment->update([
        'amount' => $request->amount,
        'paid_at' => Carbon::now(), 
    ]);

    return response()->json(['message' => 'Payment updated successfully']);
    }


    public function destroy($id)
    {
        $payment = DriverPayment::find($id);
        if (!$payment) {
            return response()->json(['message' => 'Driver payment not found'], 404);
        }

        $payment->delete();
        return response()->json(['message' => 'Driver payment deleted successfully']);
    }
}
