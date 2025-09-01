@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-dark">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Driver Details</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" style="color: #000000;">
                    <tbody>
                        <tr>
                            <th style="width: 30%;">Driver ID</th>
                            <td>{{ $driver->id }}</td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td>{{ $driver->name }}</td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td>{{ $driver->phone }}</td>
                        </tr>
                        <tr>
                            <th>License Number</th>
                            <td>{{ $driver->license_number }}</td>
                        </tr>
                        <tr>
                            <th>License File</th>
                            <td>
                                @if ($driver->license_file)
                                    <a href="{{ asset('uploads/licenses/' . $driver->license_file) }}" target="_blank" class="btn btn-sm btn-primary mb-2">View License</a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Photo</th>
                            <td>
                                @if ($driver->photo)
                                    <img src="{{ asset('uploads/drivers/' . $driver->photo) }}" width="150" class="img-thumbnail">
                                @else
                                    <span class="text-muted">No Photo</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Available</th>
                            <td>{{ $driver->is_available ? 'Yes' : 'No' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <a href="{{ route('drivers.index') }}" class="btn" style="background-color: #27548A; color: white;">Back to List</a>
        </div>
    </div>
</div>
@endsection
