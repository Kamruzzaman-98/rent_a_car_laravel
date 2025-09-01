<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\DriverPayment;
use App\Models\Payment;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    public function bookingInvoice($id)
{
    // Load booking and relations
    $booking = Booking::with(['customer.carUser', 'car', 'driver'])->findOrFail($id);

    // Calculate 
    $start = Carbon::parse($booking->start_date);
    $end = Carbon::parse($booking->end_date);
    $days = $start->diffInDays($end) + 1;

    $price_per_day = $booking->car->price_per_day ?? 0;
    $base_price = $days * $price_per_day;

    $taxes = round($base_price * 0, 2); 

    // Driver fee
    $driver_fee = DriverPayment::whereHas('assignment', function ($q) use ($id) {
        $q->where('booking_id', $id);
    })->value('amount') ?? 0;

    // Total price
    $total_price = $base_price + $driver_fee + $taxes;


  $payment = Payment::where('booking_id', $booking->id)
            ->where('status', 'paid')
            ->first(); 


    if ($payment) {
        $total_paid = $total_price;
        $due = 0;
    } else {
        $total_paid = 0;
        $due = $total_price;
    }

    return view('invoices.booking_invoice', [
        'booking'     => $booking,
        'base_price'  => $base_price,
        'driver_fee'  => $driver_fee,
        'taxes'       => $taxes,
        'total_price' => $total_price,
        'total_paid'  => $total_paid,
        'due'         => $due,
    ]);
}

}
