@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Assignment Details</h4>
        </div>
        <div class="card-body" style="color: #222831;">
            <p><strong>Assignment ID:</strong> {{ $assignment->id }}</p>
            <p><strong>Driver:</strong> {{ $assignment->driver->name ?? 'N/A' }}</p>
            <p><strong>Booking ID:</strong> {{ $assignment->booking_id }}</p>
        </div>
    </div>
    <a href="{{ route('driver-assignments.index') }}" class="btn mt-3" style="background-color: #27548A; color: white;">Back To List</a>
</div>
@endsection
