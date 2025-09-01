@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Edit Customer</h4>
        </div>
        <div class="card-body" style="color: #000000;">
            <form action="{{ route('customers.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="car_user_id" class="form-label">Customer Name:</label>
                    <select name="car_user_id" id="car_user_id" class="form-select" required>
                        <option value="" disabled>Select User</option>
                        @foreach($carUsers as $user)
                            <option value="{{ $user->id }}" {{ $user->id == $customer->car_user_id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone:</label>
                    <input type="text" name="phone" id="phone" value="{{ $customer->phone }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address:</label>
                    <textarea name="address" id="address" class="form-control" required>{{ $customer->address }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="license_number" class="form-label">License Number:</label>
                    <input type="text" name="license_number" id="license_number" value="{{ $customer->license_number }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="license_file" class="form-label">License File (new):</label>
                    <input type="file" name="license_file" id="license_file" class="form-control">
                    @if($customer->license_file)
                        <div class="mt-2">
                            <small>Current: 
                                <a href="{{ url('licenses/' . $customer->license_file) }}" target="_blank">View</a>
                            </small>
                        </div>
                    @endif
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Update Customer</button>
                    <a href="{{ route('customers.index') }}" class="btn text-white" style="background-color: #27548A;">Back to List</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
