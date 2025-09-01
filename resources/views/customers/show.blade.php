@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-dark">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Customer Details</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" style="color: #000000;">
                    <tbody>
                        <tr>
                            <th style="width: 30%;">Customer ID</th>
                            <td>{{ $carUser->id }}</td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td>{{ $carUser->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td>{{ $customer->phone }}</td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td>{{ $customer->address }}</td>
                        </tr>
                        <tr>
                            <th>License Number</th>
                            <td>{{ $customer->license_number }}</td>
                        </tr>
                        <tr>
                            <th>License File</th>
                            <td>
                                @if($customer->license_file)
                                    <img src="{{ url('licenses/' . $customer->license_file) }}" width="200" class="img-thumbnail mb-2">
                                    <br>
                                    <a href="{{ url('licenses/' . $customer->license_file) }}" target="_blank" class="btn btn-sm btn-primary">View Full</a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <a href="{{ route('customers.index') }}" class="btn" style="background-color: #27548A; color: white;">Back to List</a>
        </div>
    </div>
</div>
@endsection
