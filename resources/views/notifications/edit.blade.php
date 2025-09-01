@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Edit Notification</h4>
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

            <form action="{{ route('notifications.update', $notification->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="car_user_id" class="form-label">User</label>
                    <select name="car_user_id" id="car_user_id" class="form-select" required>
                        <option value="">-- Select User --</option>
                        @foreach($carUsers as $user)
                            <option value="{{ $user->id }}" {{ (old('car_user_id', $notification->car_user_id) == $user->id) ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea name="message" id="message" rows="3" class="form-control" required>{{ old('message', $notification->message) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>
                    <input type="text" name="type" id="type" class="form-control" value="{{ old('type', $notification->type) }}" required>
                </div>

                <div class="mb-3">
                    <label for="is_read" class="form-label">Status</label>
                    <select name="is_read" id="is_read" class="form-select">
                        <option value="0" {{ (old('is_read', $notification->is_read) == 0) ? 'selected' : '' }}>Unread</option>
                        <option value="1" {{ (old('is_read', $notification->is_read) == 1) ? 'selected' : '' }}>Read</option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Update Notification</button>
                    <a href="{{ route('notifications.index') }}" class="btn text-white" style="background-color: #27548A;"> Back To List</a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
