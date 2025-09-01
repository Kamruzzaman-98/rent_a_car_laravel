@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-dark">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Notifications List</h4>
        </div>
        <div class="card-body" style="color: #000000;">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-3">
                <a href="{{ route('notifications.create') }}" class="btn" style="background-color: #27548A; color: white;">
                    Add Notification
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" style="color: #222831;">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Message</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th style="width: 200px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($notifications as $notification)
                            <tr>
                                <td>{{ $notification->id }}</td>
                                <td>{{ $notification->carUser->name ?? 'N/A' }}</td>
                                <td>{{ Str::limit($notification->message, 50) }}</td>
                                <td>{{ $notification->type }}</td>
                                <td>
                                    @if($notification->is_read)
                                        <span class="badge bg-success">Read</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Unread</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('notifications.show', $notification->id) }}" class="btn btn-sm" style="background-color: #27548A; color: white;">Show</a>
                                    <a href="{{ route('notifications.edit', $notification->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                                    <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure to delete this notification?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No notifications found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
