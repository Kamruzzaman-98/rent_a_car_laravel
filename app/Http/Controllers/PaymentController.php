<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Libraries\Core\File;
use Illuminate\Pagination\Paginator;
use App\Models\Booking;
use App\Models\payment;



class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('booking')->get();
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $bookings = Booking::all();
        return view('payments.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric',
            'payment_method' => 'required|in:Cash,bKash,Card',
            'status' => 'required|in:paid,refunded,failed',
            'transaction_id' => 'nullable|string|max:100',
        ]);

        Payment::create($request->all());

        return redirect()->route('payments.index');
    }

    public function show(Payment $payment)
    {
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $bookings = Booking::all();
        return view('payments.edit', compact('payment', 'bookings'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric',
            'payment_method' => 'required|in:Cash,bKash,Card',
            'status' => 'required|in:paid,refunded,failed',
            'transaction_id' => 'nullable|string|max:100',
        ]);

        $payment->update($request->all());

        return redirect()->route('payments.index');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index');
    }

public function getBookingAmount($id)
{
    $booking = Booking::with(['car'])->findOrFail($id);

    $start = \Carbon\Carbon::parse($booking->start_date);
    $end = \Carbon\Carbon::parse($booking->end_date);
    $days = $start->diffInDays($end) + 1;

    $price_per_day = $booking->car->price_per_day ?? 0;
    $base_price = $days * $price_per_day;

    $taxes = round($base_price * 0, 2); 

    $driver_fee = \App\Models\DriverPayment::whereHas('assignment', function ($q) use ($id) {
        $q->where('booking_id', $id);
    })->value('amount') ?? 0;

    $total_price = $base_price + $driver_fee + $taxes;

    return response()->json(['amount' => $total_price]);
}

public function refund(Payment $payment)
    {
        // Update status to refunded
        $payment->status = 'refunded';
        $payment->save();

        return redirect()->route('payments.index')->with('success', 'Payment marked as refunded.');
    }


}