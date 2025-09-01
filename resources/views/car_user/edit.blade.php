@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Edit User</h4>
        </div>
        <div class="card-body" style="color: #000000;">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('car-users.update', $carUser->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Name:</label>
                    <input type="text" name="name" id="name" class="form-control"
                           value="{{ old('name', $carUser->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" name="email" id="email" class="form-control"
                           value="{{ old('email', $carUser->email) }}" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password <small>(Leave blank if not changing)</small>:</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Role:</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="admin" {{ old('role', $carUser->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="staff" {{ old('role', $carUser->role) == 'staff' ? 'selected' : '' }}>Staff</option>
                        <option value="customer" {{ old('role', $carUser->role) == 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Update User</button>
                    <a href="{{ route('car-users.index') }}" class="btn text-white" style="background-color: #27548A;">Back to User List</a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
