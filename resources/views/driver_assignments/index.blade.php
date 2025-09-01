@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-white">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Driver Assignments</h4>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('driver-assignments.create') }}" class="btn" style="background-color: #27548A; color: white;">Assign Driver</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" style="color: #222831;">
                    <thead style="color: #000000;">
                        <tr>
                            <th>ID</th>
                            <th>Driver Name</th>
                            <th>Booking ID</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                        <tr>
                            <td>{{ $assignment->id }}</td>
                            <td>{{ $assignment->driver->name ?? 'N/A' }}</td>
                            <td>{{ $assignment->booking_id }}</td>
                            <td>
                                <a href="{{ route('driver-assignments.show', $assignment->id) }}" class="btn btn-sm" style="background-color: #27548A; color: white;">View</a>
                                <a href="{{ route('driver-assignments.edit', $assignment->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                                <form action="{{ route('driver-assignments.destroy', $assignment->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this assignment?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No driver assignments found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
