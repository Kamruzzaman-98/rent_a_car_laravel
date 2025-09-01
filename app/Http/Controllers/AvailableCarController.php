<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AvailableCarController extends Controller
{
    public function index()
    {
        return view('available_cars.index');
    }

    public function filter(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // Filter those cars which are NOT booked in that date range
        $bookedCarIds = DB::table('bookings')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($query) use ($startDate, $endDate) {
                        $query->where('start_date', '<=', $startDate)
                              ->where('end_date', '>=', $endDate);
                    });
            })
            ->pluck('car_id');

        $availableCars = DB::table('cars')
            ->whereNotIn('id', $bookedCarIds)
            ->where('status', 'Available')
            ->get();

        return view('available_cars.index', [
            'availableCars' => $availableCars,
            'start_date'    => $startDate,
            'end_date'      => $endDate,
        ]);
    }
}