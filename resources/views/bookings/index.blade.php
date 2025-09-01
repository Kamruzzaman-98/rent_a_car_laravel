@extends('layouts.master')

@section('page')

<div class="container">
    <!-- Card for Bookings Listing -->
    <div class="card shadow text-white">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Bookings</h4>
        </div>
        
        <div class="card-body">
            <!-- Action Button and Search Box -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ url('/available-cars') }}" class="btn" style="background-color: #27548A; color: white;">Create New Booking</a>

                <!-- Search form (if you want to keep it) -->
                <form action="{{ route('bookings.index') }}" method="GET" class="d-flex" role="search">
                    <input type="search" name="search" class="form-control form-control-sm me-2" placeholder="Search by Booking ID" value="{{ request('search') }}">
                    <button class="btn btn-sm btn-outline-primary" type="submit">Search</button>
                </form>
            </div>

            <!-- Bookings Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" style="color: #222831;">
                    <thead style="color: #000000;">
                        <tr>
                            <th>Booking ID</th>
                            <th>Customer</th>
                            <th>Car</th>
                            <th>Driver</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Total Fare</th>
                            <th>Actions</th>
                            <th>Activation</th>
                            <th>View Invoice</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td>{{ $booking->customer_name }}</td>
                            <td>{{ $booking->car_name }}</td>
                            <td>{{ $booking->driver_name ?? 'No Driver' }}</td>
                            <td>{{ $booking->from_location }}</td>
                            <td>{{ $booking->to_location }}</td>
                            <td>{{ $booking->start_date }}</td>
                            <td>{{ $booking->end_date }}</td>
                            <td>
                                <span class="badge bg-{{ $booking->status === 'completed' ? 'success' : ($booking->status === 'cancelled' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td>{{ number_format($booking->total_fare ?? 0) }} TK</td>
                            <td>
                                <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm" style="background-color: #27548A; color: white;">Show</a>
                                <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-sm btn-warning text-white m-1">Edit</a>
                                <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this booking?')">Delete</button>
                                </form>
                            </td>
                            <td>
                                <a href="{{ route('booking.confirm', $booking->id) }}" class="btn btn-success">Confirm</a>
                                <a href="{{ route('booking.cancel', $booking->id) }}" class="btn btn-danger m-1">Cancel</a>
                            </td>
                            <td>
                                <a href="{{ url('/bookings/' . $booking->id . '/invoice') }}" class="btn" style="background-color: #27548A; color: white;">Invoice</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="13" class="text-center text-muted">No bookings found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $bookings->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</div>

@endsection
