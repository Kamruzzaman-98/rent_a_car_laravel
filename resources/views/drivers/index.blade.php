@extends('layouts.master')

@section('page')
<div class="container">
    <!-- Card for Drivers Listing -->
    <div class="card shadow text-white">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Drivers</h4>
        </div>

        <div class="card-body">
            <!-- Action Button -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('drivers.create') }}" class="btn" style="background-color: #27548A; color: white;">Create New</a>
            </div>

            <!-- Drivers Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" style="color: #222831;">
                    <thead style="color: #000000;">
                        <tr>
                            <th>Driver ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>License Number</th>
                            <th>License File</th>
                            <th>Photo</th>
                            <th>Available</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drivers as $driver)
                            <tr>
                                <td>{{ $driver->id }}</td>
                                <td>{{ $driver->name }}</td>
                                <td>{{ $driver->phone }}</td>
                                <td>{{ $driver->license_number }}</td>
                                <td>
                                    @if ($driver->license_file)
                                        <a href="{{ asset('uploads/licenses/' . $driver->license_file) }}" target="_blank" class="btn btn-sm btn-primary">View</a>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($driver->photo)
                                        <img src="{{ asset('uploads/drivers/' . $driver->photo) }}" alt="Driver Photo" width="80">
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>{{ $driver->is_available ? 'Yes' : 'No' }}</td>
                                <td>
                                    <a href="{{ route('drivers.show', $driver->id) }}" class="btn btn-sm" style="background-color: #27548A; color: white;">Show</a>
                                    <a href="{{ route('drivers.edit', $driver->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                                    <form action="{{ route('drivers.destroy', $driver->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this driver?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">No drivers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
