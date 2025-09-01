@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-dark">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Booking Details</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" style="color: #000000;">
                    <tbody>
                        <tr>
                            <th style="width: 30%;">Booking ID</th>
                            <td>{{ $booking->id }}</td>
                        </tr>
                        <tr>
                            <th>Customer</th>
                            <td>{{ $booking->customer_name }}</td>
                        </tr>
                        <tr>
                            <th>Car</th>
                            <td>{{ $booking->car_name }}</td>
                        </tr>
                        <tr>
                            <th>Driver</th>
                            <td>{{ $booking->driver_name ?? 'No Driver' }}</td>
                        </tr>
                        <tr>
                            <th>From</th>
                            <td>{{ $booking->from_location }}</td>
                        </tr>
                        <tr>
                            <th>To</th>
                            <td>{{ $booking->to_location }}</td>
                        </tr>
                        <tr>
                            <th>Start Date</th>
                            <td>{{ $booking->start_date }}</td>
                        </tr>
                        <tr>
                            <th>End Date</th>
                            <td>{{ $booking->end_date }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge bg-{{ $booking->status === 'completed' ? 'success' : ($booking->status === 'cancelled' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Total Fare</th>
                            <td>{{ $booking->total_price }} TK</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <a href="{{ route('bookings.index') }}" class="btn" style="background-color: #27548A; color: white;">Back to Bookings</a>
        </div>
    </div>
</div>
@endsection
