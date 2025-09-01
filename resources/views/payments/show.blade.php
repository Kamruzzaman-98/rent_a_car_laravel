@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-dark">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Payment Details</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" style="color: #000000;">
                    <tbody>
                        <tr>
                            <th style="width: 30%;">Booking ID</th>
                            <td>{{ $payment->booking_id }}</td>
                        </tr>
                        <tr>
                            <th>Amount</th>
                            <td>{{ number_format($payment->amount, 2) }} Tk</td>
                        </tr>
                        <tr>
                            <th>Payment Method</th>
                            <td>{{ $payment->payment_method }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>{{ ucfirst($payment->status) }}</td>
                        </tr>
                        <tr>
                            <th>Transaction ID</th>
                            <td>{{ $payment->transaction_id }}</td>
                        </tr>
                        <tr>
                            <th>Paid At</th>
                            <td>{{ $payment->paid_at }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <a href="{{ route('payments.index') }}" class="btn" style="background-color: #27548A; color: white;">Back to List</a>
        </div>
    </div>
</div>
@endsection
