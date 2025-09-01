@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Edit Driver</h4>
        </div>
        <div class="card-body" style="color: #000000;">
            <form action="{{ route('drivers.update', $driver->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Name:</label>
                    <input type="text" name="name" id="name" value="{{ $driver->name }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone:</label>
                    <input type="text" name="phone" id="phone" value="{{ $driver->phone }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="license_number" class="form-label">License Number:</label>
                    <input type="text" name="license_number" id="license_number" value="{{ $driver->license_number }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="license_file" class="form-label">License File (new):</label>
                    <input type="file" name="license_file" id="license_file" class="form-control">
                    @if ($driver->license_file)
                        <div class="mt-2">
                            <small>Current: 
                                <a href="{{ asset('uploads/licenses/' . $driver->license_file) }}" target="_blank">View</a>
                            </small>
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="photo" class="form-label">Photo (new):</label>
                    <input type="file" name="photo" id="photo" class="form-control">
                    @if ($driver->photo)
                        <div class="mt-2">
                            <img src="{{ asset('uploads/drivers/' . $driver->photo) }}" width="80" class="img-thumbnail">
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="is_available" class="form-label">Is Available:</label>
                    <select name="is_available" id="is_available" class="form-select" required>
                        <option value="1" {{ $driver->is_available ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ !$driver->is_available ? 'selected' : '' }}>No</option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Update Driver</button>
                    <a href="{{ route('drivers.index') }}" class="btn text-white" style="background-color: #27548A;">Back to List</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
