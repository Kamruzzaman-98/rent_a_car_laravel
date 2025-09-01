@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Edit Car Expense</h4>
        </div>
        <div class="card-body" style="color: #000000;">
            <form method="POST" action="{{ route('car-expenses.update', $expense->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="car_id" class="form-label">Car</label>
                    <select name="car_id" id="car_id" class="form-select" required>
                        @foreach($cars as $car)
                            <option value="{{ $car->id }}" {{ $expense->car_id == $car->id ? 'selected' : '' }}>
                                {{ $car->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3" required>{{ $expense->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" name="amount" id="amount" class="form-control" value="{{ $expense->amount }}" required>
                </div>

                <div class="mb-3">
                    <label for="expense_date" class="form-label">Expense Date</label>
                    <input type="date" name="expense_date" id="expense_date" class="form-control" value="{{ $expense->expense_date }}" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Update Expense</button>
                    <a href="{{ route('car-expenses.index') }}" class="btn text-white" style="background-color: #27548A;">Back to List</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
