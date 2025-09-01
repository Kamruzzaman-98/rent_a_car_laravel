<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentApiController extends Controller
{
    public function index()
    {
        return response()->json(Payment::with('booking')->get());
    }

    public function show($id)
    {
        $payment = Payment::with('booking')->find($id);
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }
        return response()->json($payment);
    }

     public function store(Request $request)
    {
    $validated = $request->validate([
        'booking_id' => 'required|exists:bookings,id',
        'amount' => 'required|numeric|min:0',
        'payment_method' => 'required|in:Cash,bKash,Card',
        'status' => 'required|in:paid,refunded,failed',
        'transaction_id' => 'nullable|string',
    ]);

    $validated['paid_at'] = now(); // Auto timestamp

    $payment = DB::table('payments')->insert($validated);

    return response()->json(['message' => 'Payment saved successfully']);
    }



    public function update(Request $request, $id)
    {
    $request->validate([
        'booking_id' => 'required|exists:bookings,id',
        'amount' => 'required|numeric',
        'payment_method' => 'required|in:Cash,bKash,Card',
        'status' => 'required|in:paid,refunded,failed',
        'transaction_id' => 'nullable|string',
    ]);

    $payment = Payment::findOrFail($id);

    $payment->booking_id = $request->booking_id;
    $payment->amount = $request->amount;
    $payment->payment_method = $request->payment_method;
    $payment->status = $request->status;
    $payment->transaction_id = $request->transaction_id ?? 'N/A';
    $payment->paid_at = now();

    $payment->save();

    return response()->json(['message' => 'Payment updated successfully.']);
    }

    public function destroy($id)
    {
        $payment = Payment::find($id);
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $payment->delete();
        return response()->json(['message' => 'Payment deleted successfully']);
    }

    
    public function refund($id)
    {
    $payment = Payment::findOrFail($id);
    $payment->status = 'refunded';
    $payment->save();

    return response()->json(['message' => 'Payment marked as refunded successfully.']);
    }




}
