<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Car;
use App\Models\Driver;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings = Booking::count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $cancelledBookings = Booking::where('status', 'cancelled')->count();

        $totalCars = Car::count();
        $availableCars = Car::where('status', 'available')->count();
        $rentedCars = Car::where('status', 'rented')->count();

        $totalCustomers = Customer::count();
        $totalDrivers = Driver::count();
        $availableDrivers = Driver::where('is_available', 1)->count();

        return view('dashboard.index', compact(
            'totalBookings',
            'confirmedBookings',
            'cancelledBookings',
            'totalCars',
            'availableCars',
            'rentedCars',
            'totalCustomers',
            'totalDrivers',
            'availableDrivers'
        ));
    }
}
