@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Edit Booking</h4>
        </div>
        <div class="card-body" style="color: #000000;">
            <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="customer_name" class="form-label">Customer Name:</label>
                    <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', $booking->customer_name) }}" class="form-control" required>
                    @error('customer_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="car_name" class="form-label">Car Name:</label>
                    <input type="text" id="car_name" name="car_name" value="{{ old('car_name', $booking->car_name) }}" class="form-control" required>
                    @error('car_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="driver_id" class="form-label">Driver:</label>
                    <select id="driver_id" name="driver_id" class="form-select">
                        <option value="">No Driver</option>
                        @foreach ($drivers as $driver)
                            <option value="{{ $driver->id }}" {{ old('driver_id', $booking->driver_id) == $driver->id ? 'selected' : '' }}>
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('driver_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="from_location" class="form-label">From Location:</label>
                    <input type="text" id="from_location" name="from_location" value="{{ old('from_location', $booking->from_location) }}" class="form-control" required>
                    @error('from_location')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="to_location" class="form-label">To Location:</label>
                    <input type="text" id="to_location" name="to_location" value="{{ old('to_location', $booking->to_location) }}" class="form-control" required>
                    @error('to_location')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="start_date" class="form-label">Start Date:</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $booking->start_date) }}" class="form-control" required>
                    @error('start_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="end_date" class="form-label">End Date:</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $booking->end_date) }}" class="form-control" required>
                    @error('end_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status:</label>
                    <select id="status" name="status" class="form-select" required>
                        <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="completed" {{ old('status', $booking->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="total_price" class="form-label">Total Fare (TK):</label>
                    <input type="number" step="0.01" id="total_price" name="total_price" value="{{ old('total_price', $booking->total_price) }}" class="form-control" required>
                    @error('total_price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Update Booking</button>
                    <a href="{{ route('bookings.index') }}" class="btn text-white" style="background-color: #27548A;">Back to List</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
