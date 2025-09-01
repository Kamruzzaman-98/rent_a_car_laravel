@extends('layouts.master')

@section('page')
<div class="container mt-4">
    <div class="card shadow mb-4">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Search Available Cars</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('available-cars.filter') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" required value="{{ old('start_date', $start_date ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" required value="{{ old('end_date', $end_date ?? '') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn text-white w-100" style="background-color: #27548A;">Search Car</button>
                </div>
            </form>
        </div>
    </div>

    @if (isset($availableCars))
        <div class="card shadow mb-4">
            <div class="card-header text-white" style="background-color: #27548A;">
                <h5 class="mb-0">Available Cars from {{ $start_date }} to {{ $end_date }}</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse ($availableCars as $car)
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                @if ($car->image)
                                    <img src="{{ url('car_images/' . $car->image) }}" width="100" class="img-thumbnail">
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $car->name }}</h5>
                                    <p class="card-text">License: {{ $car->license_plate }}</p>
                                    <p class="card-text">Price/Day: {{ $car->price_per_day }} TK</p>
                                    <span class="badge bg-success">Available</span>
                                </div>
                                <div class="card-footer text-end">
                                  <a href="{{ route('bookings.create', ['car_id' => $car->id, 'start_date' => '2025-06-01', 'end_date' => '2025-06-05']) }}" class="btn btn-primary">Book Now</a>

                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-danger">No cars available in this date range.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    <div class="d-grid d-md-flex mb-5">
        <a href="{{ route('bookings.index') }}" class="btn text-white" style="background-color: #27548A;">Back To Bookings</a>
    </div>
</div>
@endsection
