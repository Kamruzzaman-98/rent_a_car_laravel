<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\DriverPayment;
use App\Models\Payment;
use Carbon\Carbon;

class InvoiceApiController extends Controller
{
public function bookingInvoice($id)
{
    $booking = Booking::with(['customer.carUser', 'car', 'driver'])->find($id);

    if (!$booking) {
        return response()->json(['message' => 'Booking not found'], 404);
    }

    $start = Carbon::parse($booking->start_date);
    $end = Carbon::parse($booking->end_date);
    $days = $start->diffInDays($end) + 1;

    $price_per_day = $booking->car->price_per_day ?? 0;
    $base_price = $days * $price_per_day;

    $taxes = round($base_price * 0, 2);

  
    $driver_fee = DriverPayment::whereHas('assignment', function ($q) use ($id) {
        $q->where('booking_id', $id);
    })->value('amount') ?? 0;

    $total_price = $base_price + $driver_fee + $taxes;

    
    $total_paid = Payment::where('booking_id', $id)
        ->where('status', 'paid')
        ->sum('amount');

    $due = $total_price - $total_paid;

    return response()->json([
        'booking' => $booking,
        'base_price' => $base_price,
        'driver_fee' => $driver_fee,
        'taxes' => $taxes,
        'total_price' => $total_price,
        'total_paid' => $total_paid,
        'due' => $due,
        'days' => $days
    ]);
}
}
