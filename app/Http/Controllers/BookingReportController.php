<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Libraries\Core\File;
use Illuminate\Pagination\Paginator;
use App\Models\Booking;

class BookingReportController extends Controller
{
    public function summary(Request $request)
    {
        $bookings = Booking::with(['customer.carUser', 'car'])
            ->when($request->start_date, function ($query) use ($request) {
                $query->whereDate('start_date', '>=', $request->start_date);
            })
            ->when($request->end_date, function ($query) use ($request) {
                $query->whereDate('end_date', '<=', $request->end_date);
            })
            ->get();

        return view('reports.booking_summary', compact('bookings'));
    }
}
