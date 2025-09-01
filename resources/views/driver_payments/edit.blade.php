@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Edit Driver Payment</h4>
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

            <form action="{{ route('driver-payments.update', $payment->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="driver_id" class="form-label">Driver:</label>
                    <select name="driver_id" id="driver_id" class="form-select" required>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}" {{ old('driver_id', $payment->driver_id) == $driver->id ? 'selected' : '' }}>
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="assignment_id" class="form-label">Assignment ID:</label>
                    <select name="assignment_id" id="assignment_id" class="form-select" required>
                        @foreach($assignments as $assignment)
                            <option value="{{ $assignment->id }}" {{ old('assignment_id', $payment->assignment_id) == $assignment->id ? 'selected' : '' }}>
                                {{ $assignment->id }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Amount (TK):</label>
                    <input type="number" name="amount" id="amount" class="form-control"
                           value="{{ old('amount', $payment->amount) }}" required step="0.01" min="0">
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Update Payment</button>
                    <a href="{{ route('driver-payments.index') }}" class="btn text-white" style="background-color: #27548A;">Back to Payment List</a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
