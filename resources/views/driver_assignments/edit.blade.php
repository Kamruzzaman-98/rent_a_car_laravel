@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-white">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Edit Driver Assignment</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('driver-assignments.update', $assignment->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="driver_id" class="form-label" style="color:#222831;">Driver:</label>
                    <select name="driver_id" id="driver_id" class="form-select">
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}" {{ $assignment->driver_id == $driver->id ? 'selected' : '' }}>
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="booking_id" class="form-label" style="color:#222831;">Booking ID: </label>
                    <select name="booking_id" id="booking_id" class="form-select">
                        @foreach($bookings as $booking)
                            <option value="{{ $booking->id }}" {{ $assignment->booking_id == $booking->id ? 'selected' : '' }}>
                                {{ $booking->id }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="{{ route('driver-assignments.index') }}" class="btn text-white" style="background-color: #27548A;">Back to List</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
