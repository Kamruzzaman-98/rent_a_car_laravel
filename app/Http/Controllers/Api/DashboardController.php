<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Car;
use App\Models\Driver;
use App\Models\Payment;

class DashboardController extends Controller
{
public function summary()
{
    $bookings = Booking::with(['customer', 'car'])
                ->latest()
                ->take(5)
                ->get();

    return response()->json([
        'total_bookings' => Booking::count(),
        'total_cars' => Car::count(),
        'available_cars' => Car::where('status', 'available')->count(),
        'rented_cars' => Car::where('status', 'rented')->count(),
        'total_customers' => Customer::count(),
        'total_drivers' => Driver::count(),
        'available_drivers' => Driver::where('is_available', 1)->count(),
        'total_payments' => Payment::sum('amount'),
        'latest_bookings' => $bookings,
    ]);
}



}
