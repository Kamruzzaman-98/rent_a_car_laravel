@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Edit Payment</h4>
        </div>
        <div class="card-body" style="color: #000000;">
            <form action="{{ route('payments.update', $payment->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Booking -->
                <div class="mb-3">
                    <label for="booking_id" class="form-label">Booking ID:</label>
                    <select name="booking_id" id="booking_id" class="form-select" required readonly>
                        <option value="" disabled>Select Booking</option>
                        @foreach($bookings as $booking)
                            <option value="{{ $booking->id }}" {{ $booking->id == $payment->booking_id ? 'selected' : '' }}>
                                {{ $booking->id }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Amount -->
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount (Tk):</label>
                    <input type="number" step="0.01" name="amount" id="amount" value="{{ $payment->amount }}" class="form-control" required readonly>
                </div>

                <!-- Payment Method -->
                <div class="mb-3">
                    <label for="payment_method" class="form-label">Payment Method:</label>
                    <select name="payment_method" id="payment_method" class="form-select" required>
                        <option value="Cash" {{ $payment->payment_method == 'Cash' ? 'selected' : '' }}>Cash</option>
                        <option value="bKash" {{ $payment->payment_method == 'bKash' ? 'selected' : '' }}>bKash</option>
                        <option value="Card" {{ $payment->payment_method == 'Card' ? 'selected' : '' }}>Card</option>
                    </select>
                </div>

                <!-- Transaction ID (conditionally shown) -->
                <div class="mb-3" id="transaction_id_group" style="display: none;">
                    <label for="transaction_id" class="form-label">Transaction ID:</label>
                    <input type="text" name="transaction_id" id="transaction_id" value="{{ $payment->transaction_id }}" class="form-control">
                </div>

                <!-- Status -->
                <div class="mb-3">
                    <label for="status" class="form-label">Status:</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="paid" {{ $payment->status == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="refunded" {{ $payment->status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                        <option value="failed" {{ $payment->status == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Update Payment</button>
                    <a href="{{ route('payments.index') }}" class="btn text-white" style="background-color: #27548A;">Back to List</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleTransactionInput() {
        const paymentMethod = document.getElementById('payment_method').value;
        const transactionGroup = document.getElementById('transaction_id_group');

        if (paymentMethod === 'bKash' || paymentMethod === 'Card') {
            transactionGroup.style.display = 'block';
        } else {
            transactionGroup.style.display = 'none';
            document.getElementById('transaction_id').value = ''; // clear value if hidden
        }
    }

    // Run on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleTransactionInput();

        // Add change event listener
        document.getElementById('payment_method').addEventListener('change', toggleTransactionInput);
    });
</script>
@endsection
