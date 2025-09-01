@extends('layouts.app')

@section('content')
    <h2>Confirm Delete Booking</h2>

    <p>
        Are you sure you want to delete this booking?
    </p>

    <ul>
        <li><strong>Customer:</strong> {{ $booking->customer->name }}</li>
        <li><strong>Car:</strong> {{ $booking->car->name }}</li>
        <li><strong>Start Date:</strong> {{ $booking->start_date }}</li>
        <li><strong>End Date:</strong> {{ $booking->end_date }}</li>
        <li><strong>Status:</strong> {{ $booking->status }}</li>
        <li><strong>Total Fare:</strong> {{ $booking->total_price }}</li>
    </ul>

    <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" style="display: inline;">
        @csrf
        @method('DELETE')
        <button type="submit">Yes, Delete</button>
    </form>

    <a href="{{ route('bookings.index') }}" style="margin-left: 10px;">Cancel</a>
@endsection
