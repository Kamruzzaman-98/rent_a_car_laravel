@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
      <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Create New Car</h4>
        </div>
        <div class="card-body" style="color: #000000;">
            <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Car Name:</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="category_id" class="form-label">Category:</label>
                    <select name="category_id" id="category_id" class="form-select" required>
                        <option value="" disabled selected> Select Category </option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="license_plate" class="form-label">License Plate:</label>
                    <input type="text" name="license_plate" id="license_plate" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status:</label>
                    <select name="status" id="status" class="form-select">
                        <option value="available">Available</option>
                        <option value="rented">Rented</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Car Image:</label>
                    <input type="file" name="image" id="image" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="price_per_day" class="form-label">Rent per Day:</label>
                    <input type="number" step="0.01" name="price_per_day" id="price_per_day" class="form-control" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Save Car</button>
                    <a href="{{ route('cars.index') }}" class="btn text-white" style="background-color: #27548A;">Back to List</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
