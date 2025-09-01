@extends('layouts.master')

@section('page')
<div class="container">
    <!-- Card for Customers Listing -->
    <div class="card shadow text-white">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Customers</h4>
        </div>

        <div class="card-body">
            <!-- Action Button -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('customers.create') }}" class="btn" style="background-color: #27548A; color: white;">Create New</a>
            </div>

            <!-- Customers Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" style="color: #222831;">
                    <thead style="color: #000000;">
                        <tr>
                            <th>Customer ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>License Number</th>
                            <th>License File</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $cus)
                            <tr>
                                <td>{{ $cus->id }}</td>
                                <td>{{ $cus->user->name ?? 'N/A' }}</td>
                                <td>{{ $cus->phone }}</td>
                                <td>{{ $cus->address }}</td>
                                <td>{{ $cus->license_number }}</td>
                                <td>
                                    @if($cus->license_file)
                                        <a href="{{ url('licenses/' . $cus->license_file) }}" target="_blank" class="btn btn-sm btn-primary">View</a>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('customers.show', $cus->id) }}" class="btn btn-sm" style="background-color: #27548A; color: white;">Show</a>
                                    <a href="{{ route('customers.edit', $cus->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                                    <a href="{{ route('customers.confirm', $cus->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Delete this customer?')">Delete</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No customers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
