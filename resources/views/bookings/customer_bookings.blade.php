@extends('layouts.app')

@section('content')
    <h2>Bookings for {{ $customer->carUser->name ?? 'Customer' }}</h2>

    @if($bookings->isEmpty())
        <p>No bookings found for this customer.</p>
    @else
        <table border="1" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>Car</th>
                    <th>Driver</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->car->name ?? 'N/A' }}</td>
                        <td>{{ $booking->driver->name ?? 'No Driver' }}</td>
                        <td>{{ $booking->from_location ?? 'N/A' }}</td>
                        <td>{{ $booking->to_location ?? 'N/A' }}</td>
                        <td>{{ $booking->start_date }}</td>
                        <td>{{ $booking->end_date }}</td>
                        <td>{{ ucfirst($booking->status) }}</td>
                        <td>{{ number_format($booking->total_price, 2) }} TK</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
