@extends('layouts.master')

@section('page')
<div class="container">
    <!-- Card for Cars Listing -->
    <div class="card shadow text-white"> <!-- Dark Background for Card -->
        <div class="card-header" style="background-color: #27548A;"> <!-- Custom Blue Background -->
            <h4 class="mb-0" style="color: white;">Cars</h4> <!-- White Text on Custom Blue Background -->
        </div>
        <div class="card-body">
            <!-- Action Button -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('cars.create') }}" class="btn" style="background-color: #27548A; color: white;">Create New</a> <!-- Custom Blue Button -->
            </div>

            <!-- Cars Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle"  style="color: #222831;">
                    <thead style="color: #000000;">
                        <tr>
                            <th>Car ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>License Plate</th>
                            <th>Image</th>
                            <th>Status</th>
                            <th>Rent/Day</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cars as $car)
                        <tr>
                            <td>{{ $car->id }}</td>
                            <td>{{ $car->name }}</td>
                            <td>{{ $car->category->name ?? 'N/A' }}</td>
                            <td>{{ $car->license_plate }}</td>
                            <td>
                                @if($car->image)
                                    <img src="{{ url('car_images/' . $car->image) }}" width="100" class="img-thumbnail">
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $car->status === 'available' ? 'success' : 'danger' }}">
                                    {{ ucfirst($car->status) }}
                                </span>
                            </td>
                            <td>{{ $car->price_per_day }}</td>
                            <td>
                                <a href="{{ route('cars.show', $car->id) }}" class="btn btn-sm" style="background-color: #27548A; color: white;">Show</a> <!-- Custom Blue Button -->
                                <a href="{{ route('cars.edit', $car->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                                <form action="{{ route('cars.destroy', $car->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this car?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No cars found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
