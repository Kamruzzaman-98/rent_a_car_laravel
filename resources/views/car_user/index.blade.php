@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-white">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Car Users List</h4>
        </div>
        <div class="card-body" style="color: #000000;">

            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            <div class="mb-3">
                <a href="{{ route('car-users.create') }}" class="btn" style="background-color: #27548A; color: white;">
                    Create New User
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" style="color: #222831;">
                    <thead style="color: #000000;">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td>
                                <a href="{{ route('car-users.show', $user->id) }}" class="btn btn-sm" style="background-color: #27548A; color: white;">Show</a>
                                <a href="{{ route('car-users.edit', $user->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>

                                <form action="{{ route('car-users.destroy', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this user?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No users found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
