@extends('layouts.master')

@section('page')
<div class="container">
    <!-- Card for Car Details -->
    <div class="card shadow text-dark"> <!-- Dark Background for Card -->
        <div class="card-header" style="background-color: #27548A;"> <!-- Custom Blue Background -->
            <h4 class="mb-0" style="color: white;">Car Details</h4> <!-- White Text on Custom Blue Background -->
        </div>
   <div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" style="color: #000000;">
            <tbody>
                <tr>
                    <th style="width: 30%;">Car ID</th>
                    <td>{{ $car->id }}</td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td>{{ $car->name }}</td>
                </tr>
                <tr>
                    <th>Category</th>
                    <td>{{ $car->category->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>License Plate</th>
                    <td>{{ $car->license_plate }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ ucfirst($car->status) }}</td>
                </tr>
                <tr>
                    <th>Price/Day</th>
                    <td>{{ $car->price_per_day }}</td>
                </tr>
                <tr>
                    <th>Image</th>
                    <td>
                        @if($car->image)
                            <img src="{{ url('car_images/' . $car->image) }}" width="150" class="img-thumbnail">
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <a href="{{ route('cars.index') }}" class="btn" style="background-color: #27548A; color: white;">Back to List</a>
</div>
</div>
</div>
@endsection
