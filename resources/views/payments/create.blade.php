@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Create New Payment</h4>
        </div>
        <div class="card-body" style="color: #000000;">
            <form method="POST" action="{{ route('payments.store') }}">
                @csrf

                <!-- Booking Dropdown -->
                <div class="mb-3">
                    <label for="booking_id" class="form-label">Booking ID:</label>
                    <select name="booking_id" id="booking_id" class="form-select" required>
                        <option value="">Select Booking</option>
                        @foreach ($bookings as $booking)
                            <option value="{{ $booking->id }}">{{ $booking->id }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Auto-filled Amount -->
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount (Tk):</label>
                    <input type="number" step="0.01" name="amount" id="amount" class="form-control" required disabled>
                </div>

               <!-- Payment Method -->
                <div class="mb-3">
                    <label for="payment_method" class="form-label">Payment Method:</label>
                    <select name="payment_method" id="payment_method" class="form-select" required>
                        <option value="Cash">Cash</option>
                        <option value="bKash">bKash</option>
                        <option value="Card">Card</option>
                    </select>
                </div>

                <!-- Transaction ID -->
                <div class="mb-3" id="transaction_id_div" style="display:none;">
                    <label for="transaction_id" class="form-label">Transaction ID:</label>
                    <input type="text" name="transaction_id" id="transaction_id" class="form-control">
                </div>


                <!-- Status -->
                <div class="mb-3">
                    <label for="status" class="form-label">Status:</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="paid">Paid</option>
                        <option value="refunded">Refunded</option>
                        <option value="failed">Failed</option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Save Payment</button>
                    <a href="{{ route('payments.index') }}" class="btn text-white" style="background-color: #27548A;">Back to List</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        // Show/hide Transaction ID field based on payment method
        function toggleTransactionId() {
            var method = $('#payment_method').val();
            if (method === 'Cash') {
                $('#transaction_id_div').hide();
                $('#transaction_id').val(''); // Clear input if hiding
            } else {
                $('#transaction_id_div').show();
            }
        }

        // Initial check on page load
        toggleTransactionId();

        // On payment method change
        $('#payment_method').on('change', function () {
            toggleTransactionId();
        });

        // Existing booking_id change event
        $('#booking_id').on('change', function () {
            var bookingId = $(this).val();
            if (bookingId) {
                $.ajax({
                    url: '/get-booking-amount/' + bookingId,
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#amount').val(data.amount);
                    },
                    error: function () {
                        alert('Could not load booking amount.');
                    }
                });
            } else {
                $('#amount').val('');
            }
        });
    });
</script>


@endsection
