@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-dark mt-4">
        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Notification Details</h4>
        </div>
        <div class="card-body" style="color: #000000;">

            <div class="table-responsive">
                <table class="table table-bordered" style="color: #000000;">
                    <tbody>
                        <tr>
                            <th style="width: 30%;">ID</th>
                            <td>{{ $notification->id }}</td>
                        </tr>
                        <tr>
                            <th>User</th>
                            <td>{{ $notification->carUser->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Message</th>
                            <td>{{ $notification->message }}</td>
                        </tr>
                        <tr>
                            <th>Type</th>
                            <td>{{ $notification->type }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($notification->is_read)
                                    <span class="badge bg-success">Read</span>
                                @else
                                    <span class="badge bg-warning text-dark">Unread</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('notifications.index') }}" class="btn" style="background-color: #27548A; color: white;">Back to List</a>
             
            </div>

        </div>
    </div>
</div>
@endsection
