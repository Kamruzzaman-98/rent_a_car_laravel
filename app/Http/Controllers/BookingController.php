<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Libraries\Core\File;
use Illuminate\Pagination\Paginator;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Customer;
use Carbon\Carbon;

class BookingController extends Controller
{



    public function index(Request $request)
{
    $search = $request->input('search');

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
        );

   
    if ($search) {
        $query->where('bookings.id', 'like', "%{$search}%");
    }

    $bookings = $query->paginate(10);

    foreach ($bookings as $booking) {
        $start = Carbon::parse($booking->start_date);
        $end = Carbon::parse($booking->end_date);
        $days = $start->diffInDays($end) + 1;

        $booking->base_price = $days * ($booking->price_per_day ?? 0);

        $driver_fee = DB::table('driver_payments')
            ->join('driver_assignments', 'driver_payments.assignment_id', '=', 'driver_assignments.id')
            ->where('driver_assignments.booking_id', $booking->id)
            ->value('amount') ?? 0;

        $booking->driver_fee = $driver_fee;

        $tax = round($booking->base_price * 0, 2);
        $booking->taxes = $tax;

        $booking->total_fare = $booking->base_price + $driver_fee;
    }

    return view('bookings.index', compact('bookings', 'search'));
}

     

    public function store(Request $request)
    {
        DB::table('bookings')->insert([
            'customer_id'   => $request->customer_id,
            'car_id'        => $request->car_id,
            'driver_id'     => $request->driver_id, 
            'from_location' => $request->from_location,
            'to_location'   => $request->to_location,
            'start_date'    => $request->start_date,
            'end_date'      => $request->end_date,
            'status'        => $request->status,
            'total_price'   => $request->total_price,
            'created_at'    => now(),
        ]);

        return redirect()->route('bookings.index');
    }


    public function show($id)
    {
        $booking = DB::table('bookings')
            ->join('customers', 'bookings.customer_id', '=', 'customers.id')
            ->join('car_users', 'customers.car_user_id', '=', 'car_users.id')
            ->join('cars', 'bookings.car_id', '=', 'cars.id')
            ->leftJoin('drivers', 'bookings.driver_id', '=', 'drivers.id')
            ->select(
                'bookings.*',
                'car_users.name as customer_name',
                'cars.name as car_name',
                'drivers.name as driver_name'
            )
            ->where('bookings.id', $id)
            ->first();

        return view('bookings.show', compact('booking'));
    }

    public function edit($id)
    {
        $booking = DB::table('bookings')
            ->leftJoin('customers', 'bookings.customer_id', '=', 'customers.id')
            ->leftJoin('car_users', 'customers.car_user_id', '=', 'car_users.id')
            ->leftJoin('cars', 'bookings.car_id', '=', 'cars.id')
            ->leftJoin('drivers', 'bookings.driver_id', '=', 'drivers.id')
            ->select(
                'bookings.*',
                'car_users.name as customer_name',
                'cars.name as car_name',
                'drivers.name as driver_name'
            )
            ->where('bookings.id', $id)
            ->first();

        $customers = DB::table('customers')
            ->join('car_users', 'customers.car_user_id', '=', 'car_users.id')
            ->select('customers.id', 'car_users.name')
            ->get();

        $cars = DB::table('cars')->select('id', 'name')->get();
        $drivers = DB::table('drivers')->select('id', 'name')->get();

        return view('bookings.edit', compact('booking', 'customers', 'cars', 'drivers'));
    }

  
    public function update(Request $request, $id)
    {
        $request->validate([
            'customer_id'   => 'required|exists:customers,id',
            'car_id'        => 'required|exists:cars,id',
            'driver_id'     => 'nullable|exists:drivers,id',
            'from_location' => 'required|string',
            'to_location'   => 'required|string',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'status'        => 'required|in:pending,confirmed,completed,cancelled',
            'total_price'   => 'required|numeric|min:0',
        ]);

        DB::table('bookings')->where('id', $id)->update([
            'customer_id'   => $request->customer_id,
            'car_id'        => $request->car_id,
            'driver_id'     => $request->driver_id,
            'from_location' => $request->from_location,
            'to_location'   => $request->to_location,
            'start_date'    => $request->start_date,
            'end_date'      => $request->end_date,
            'status'        => $request->status,
            'total_price'   => $request->total_price,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

   
    public function confirm($id)
    {
        $booking = Booking::find($id);
        return view('bookings.confirm', compact('booking'));
    }

   
    public function destroy($id)
    {
        Booking::find($id)->delete();
        return redirect()->route('bookings.index');
    }

    //.......for report
    public function customerBookings($customerId)
    {
        $bookings = Booking::with(['car', 'driver'])
            ->where('customer_id', $customerId)
            ->get();

        $customer = Customer::findOrFail($customerId);

        return view('bookings.customer_bookings', compact('bookings', 'customer'));
    }
    

    public function confirmBooking($id)
    {
        $booking = Booking::find($id);
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found!');
        }

        $booking->status = 'confirmed';
        $booking->save();

        $car = Car::find($booking->car_id);
        if ($car) {
            $car->status = 'rented';
            $car->save();
        }

        return redirect()->back()->with('success', 'Booking confirmed and car status updated.');
    }

    public function cancelBooking($id)
    {
        $booking = Booking::find($id);
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found!');
        }

        $booking->status = 'cancelled';
        $booking->save();

        $car = Car::find($booking->car_id);
        if ($car) {
            $car->status = 'available';
            $car->save();
        }

        return redirect()->back()->with('success', 'Booking cancelled and car status updated.');
    }

public function create(Request $request)
{
    $cars = DB::table('cars')->get();
    $customers = DB::table('customers')
        ->join('car_users', 'customers.car_user_id', '=', 'car_users.id')
        ->select('customers.id', 'car_users.name as customer_name')
        ->get();
    $drivers = DB::table('drivers')->get();

    $car_id = $request->query('car_id');
    $start_date = $request->query('start_date');
    $end_date = $request->query('end_date');

    $selectedCar = null;
    $price_per_day = 0;
    $total_price = 0;

    if ($car_id) {
        $selectedCar = DB::table('cars')->where('id', $car_id)->first();
        if ($selectedCar) {
            $price_per_day = $selectedCar->price_per_day;
        }
    }

    if ($start_date && $end_date && $price_per_day) {
        $start = \Carbon\Carbon::parse($start_date);
        $end = \Carbon\Carbon::parse($end_date);
        $days = $start->diffInDays($end) + 1;
        if ($days > 0) {
            $total_price = $days * $price_per_day;
        }
    }

    return view('bookings.create', compact(
        'cars', 'customers', 'drivers',
        'car_id', 'selectedCar',
        'start_date', 'end_date',
        'price_per_day', 'total_price'
    ));
}



}
