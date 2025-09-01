@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Add Car Expense</h4>
        </div>
        <div class="card-body" style="color: #000000;">
            <form method="POST" action="{{ route('car-expenses.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="car_id" class="form-label">Car</label>
                    <select name="car_id" id="car_id" class="form-select" required>
                        <option value="" disabled selected>Select Car</option>
                        @foreach($cars as $car)
                            <option value="{{ $car->id }}">{{ $car->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" name="amount" id="amount" class="form-control" required step="0.01">
                </div>

                <div class="mb-3">
                    <label for="expense_date" class="form-label">Expense Date</label>
                    <input type="date" name="expense_date" id="expense_date" class="form-control" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Save Expense</button>
                    <a href="{{ route('car-expenses.index') }}" class="btn text-white" style="background-color: #27548A;">Back to List</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
