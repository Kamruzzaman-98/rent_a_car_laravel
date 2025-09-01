<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class BookingApiController extends Controller
    {

// public function index()
// {
//     $bookings = DB::table('bookings')
//         ->join('customers', 'bookings.customer_id', '=', 'customers.id')
//         ->join('car_users', 'customers.car_user_id', '=', 'car_users.id')
//         ->join('cars', 'bookings.car_id', '=', 'cars.id')
//         ->leftJoin('drivers', 'bookings.driver_id', '=', 'drivers.id')
//         ->select(
//             'bookings.*',
//             'car_users.name as customer_name',
//             'cars.name as car_name',
//             'drivers.name as driver_name',
//             'cars.price_per_day'
//         )
//         ->get();

//     foreach ($bookings as $booking) {
//         $start = \Carbon\Carbon::parse($booking->start_date);
//         $end = \Carbon\Carbon::parse($booking->end_date);
//         $days = $start->diffInDays($end) + 1;

//         $booking->base_price = $days * ($booking->price_per_day ?? 0);

//         $driver_fee = DB::table('driver_payments')
//             ->join('driver_assignments', 'driver_payments.assignment_id', '=', 'driver_assignments.id')
//             ->where('driver_assignments.booking_id', $booking->id)
//             ->value('amount') ?? 0;

//         $booking->driver_fee = $driver_fee;
//         $booking->total_fare = $booking->base_price + $driver_fee;
//     }

//     return response()->json(['bookings' => $bookings]);
// }



public function index(Request $request)
{
    $query = DB::table('bookings')
        ->join('customers', 'bookings.customer_id', '=', 'customers.id')
        ->join('car_users', 'customers.car_user_id', '=', 'car_users.id')
        ->join('cars', 'bookings.car_id', '=', 'cars.id')
        ->leftJoin('drivers', 'bookings.driver_id', '=', 'drivers.id')
        ->select(
            'bookings.*',
            'car_users.name as customer_name',
            'cars.name as car_name',
            'drivers.name as driver_name',
            'cars.price_per_day'
        )
        ->orderBy('bookings.id', 'desc');

 
    if ($request->has('all') && $request->all == 1) {
        $bookings = $query->get();

        foreach ($bookings as $booking) {
            $start = \Carbon\Carbon::parse($booking->start_date);
            $end = \Carbon\Carbon::parse($booking->end_date);
            $days = $start->diffInDays($end) + 1;

            $base_price = $days * ($booking->price_per_day ?? 0);

            $driver_fee = DB::table('driver_payments')
                ->join('driver_assignments', 'driver_payments.assignment_id', '=', 'driver_assignments.id')
                ->where('driver_assignments.booking_id', $booking->id)
                ->value('amount') ?? 0;

            $booking->total_fare = $base_price + $driver_fee;
        }

        return response()->json($bookings); // 
    }

   
    if ($request->has('booking_id') && $request->booking_id !== '') {
        $query->where('bookings.id', $request->booking_id);
    }

    $bookings = $query->paginate(10);

  
    $bookings->getCollection()->transform(function ($booking) {
        $start = \Carbon\Carbon::parse($booking->start_date);
        $end = \Carbon\Carbon::parse($booking->end_date);
        $days = $start->diffInDays($end) + 1;

        $base_price = $days * ($booking->price_per_day ?? 0);

        $driver_fee = DB::table('driver_payments')
            ->join('driver_assignments', 'driver_payments.assignment_id', '=', 'driver_assignments.id')
            ->where('driver_assignments.booking_id', $booking->id)
            ->value('amount') ?? 0;

        $booking->total_fare = $base_price + $driver_fee;
        return $booking;
    });

    return response()->json($bookings); 
}





   public function show($id)
    {
    $booking = Booking::with(['customer.user', 'car'])->findOrFail($id);

    return response()->json([
        'booking' => [
            'id' => $booking->id,
            'customer_name' => $booking->customer->user->name ?? 'N/A',
            'car_name' => $booking->car->name ?? 'N/A',
            'driver_name' => $booking->driver->name ?? 'No Driver',
            'from_location' => $booking->from_location,
            'to_location' => $booking->to_location,
            'start_date' => $booking->start_date,
            'end_date' => $booking->end_date,
            'status' => $booking->status,
            'total_fare' => $booking->total_price,

        ]
    ]);
    }


    public function store(Request $request)
    {
    $validated = $request->validate([
        'car_id' => 'required|integer',
        'customer_id' => 'required|integer',
        'driver_id' => 'nullable|integer',
        'from_location' => 'required|string',
        'to_location' => 'required|string',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'total_price' => 'required|numeric',
        'status' => 'required|in:pending,confirmed,cancelled,completed',
    ]);

    $booking = Booking::create($validated);
    return response()->json($booking, 201);
    }



    public function update(Request $request, $id)
    {
        $booking = Booking::find($id);
        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $validated = $request->validate([
            'car_id' => 'sometimes|required|integer',
            'customer_id' => 'sometimes|required|integer',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after_or_equal:start_date',
            'total_price' => 'sometimes|required|numeric',
            'status' => 'sometimes|required|in:Pending,Confirmed,Cancelled'
        ]);

        $booking->update($validated);
        return response()->json($booking);
    }

    public function destroy($id)
    {
        $booking = Booking::find($id);
        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $booking->delete();
        return response()->json(['message' => 'Booking deleted successfully']);
    }



public function confirm($id)
{
    $booking = Booking::find($id);

    if (!$booking) {
        return response()->json(['message' => 'Booking not found.'], 404);
    }

    $booking->status = 'confirmed';
    $booking->save();

    $car = Car::find($booking->car_id);
    if ($car) {
        $car->status = 'rented';
        $car->save();
    }

    return response()->json([
        'success' => true,
        'message' => 'Booking confirmed & car marked as rented.',
        'booking' => $booking,
        'car_status' => $car ? $car->status : 'Car not found'
    ], 200);
}


public function cancel($id)
{
    $booking = Booking::find($id);

    if (!$booking) {
        return response()->json(['message' => 'Booking not found.'], 404);
    }

    $booking->status = 'cancelled';
    $booking->save();

    $car = Car::find($booking->car_id);
    if ($car) {
        $car->status = 'available';
        $car->save();
    }

    return response()->json([
        'success' => true,
        'message' => 'Booking cancelled & car marked as available.',
        'booking' => $booking,
        'car_status' => $car ? $car->status : 'Car not found'
    ], 200);
}



}
