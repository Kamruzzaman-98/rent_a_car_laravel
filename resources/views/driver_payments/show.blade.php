@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-white">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Payment Details</h4>
        </div>
        <div class="card-body" style="color: #000000;">
            <div class="table-responsive">
                <table class="table table-bordered" style="color: #000000;">
                    <tbody>
                        <tr>
                            <th style="width: 30%;">ID</th>
                            <td>{{ $payment->id }}</td>
                        </tr>
                        <tr>
                            <th>Driver</th>
                            <td>{{ $payment->driver->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Assignment ID</th>
                            <td>{{ $payment->assignment_id }}</td>
                        </tr>
                        <tr>
                            <th>Amount (TK)</th>
                            <td>{{ number_format($payment->amount, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Paid At</th>
                            <td>{{ $payment->paid_at }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <a href="{{ route('driver-payments.index') }}" class="btn" style="background-color: #27548A; color: white;">Back to Payment List</a>
        </div>
    </div>
</div>
@endsection
