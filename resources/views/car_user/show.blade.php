@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-dark">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">User Details</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" style="color: #000000;">
                    <tbody>
                        <tr>
                            <th style="width: 30%;">ID</th>
                            <td>{{ $carUser->id }}</td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td>{{ $carUser->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $carUser->email }}</td>
                        </tr>
                        <tr>
                            <th>Role</th>
                            <td>{{ ucfirst($carUser->role) }}</td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $carUser->created_at }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <a href="{{ route('car-users.index') }}" class="btn" style="background-color: #27548A; color: white;">Back to User List</a>
        </div>
    </div>
</div>

@endsection
