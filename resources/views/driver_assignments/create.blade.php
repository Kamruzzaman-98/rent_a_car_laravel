@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Assign a Driver</h4>
        </div>
        <div class="card-body" style="color: #000000;">
            <form action="{{ route('driver-assignments.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="driver_id" class="form-label">Driver</label>
                    <select name="driver_id" id="driver_id" class="form-select" required>
                        <option value="">Select Driver</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="booking_id" class="form-label">Booking</label>
                    <select name="booking_id" id="booking_id" class="form-select" required>
                        <option value="">Select Booking</option>
                        @foreach($bookings as $booking)
                            <option value="{{ $booking->id }}">Booking #{{ $booking->id }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="amount" class="form-label">Driver Payment Amount (TK):</label>
                    <input type="number" name="amount" id="amount" class="form-control" required>
                </div>


                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Assign Driver</button>
                    <a href="{{ route('driver-assignments.index') }}" class="btn text-white" style="background-color: #27548A;">Back to List</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
