@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Add Notification</h4>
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

            <form action="{{ route('notifications.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="car_user_id" class="form-label">User</label>
                    <select name="car_user_id" id="car_user_id" class="form-select" required>
                        <option value="">-- Select User --</option>
                        @foreach($carUsers as $user)
                            <option value="{{ $user->id }}" {{ old('car_user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea name="message" id="message" rows="3" class="form-control" required>{{ old('message') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>
                    <input type="text" name="type" id="type" class="form-control" required value="{{ old('type') }}">
                </div>

                <div class="mb-3">
                    <label for="is_read" class="form-label">Read Status</label>
                    <select name="is_read" id="is_read" class="form-select" required>
                        <option value="0" {{ old('is_read') == '0' ? 'selected' : '' }}>Unread</option>
                        <option value="1" {{ old('is_read') == '1' ? 'selected' : '' }}>Read</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Save Notification</button>
                    <a href="{{ route('notifications.index') }}" class="btn btn-secondary">Back To List</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
