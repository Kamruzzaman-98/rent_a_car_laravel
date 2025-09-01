@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Create New Customer</h4>
        </div>
        <div class="card-body" style="color: #000000;">
            <form action="{{ route('customers.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="car_user_id" class="form-label">Customer Name:</label>
                    <select name="car_user_id" id="car_user_id" class="form-select" required>
                        <option value="" disabled selected>Select Customer</option>
                        @foreach($carUsers as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone:</label>
                    <input type="text" name="phone" id="phone" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address:</label>
                    <textarea name="address" id="address" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="license_number" class="form-label">License Number:</label>
                    <input type="text" name="license_number" id="license_number" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="license_file" class="form-label">License File:</label>
                    <input type="file" name="license_file" id="license_file" class="form-control">
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Save Customer</button>
                    <a href="{{ route('customers.index') }}" class="btn text-white" style="background-color: #27548A;">Back to List</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
