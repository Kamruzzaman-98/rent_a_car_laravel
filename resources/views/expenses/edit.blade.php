@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Edit Expense</h4>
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

            <form action="{{ route('expenses.update', $expense->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <input type="text" name="category" id="category" class="form-control" required value="{{ old('category', $expense->category) }}">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="3" class="form-control" required>{{ old('description', $expense->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" step="0.01" min="0" name="amount" id="amount" class="form-control" required value="{{ old('amount', $expense->amount) }}">
                </div>

                <div class="mb-3">
                    <label for="expense_date" class="form-label">Expense Date</label>
                    <input type="date" name="expense_date" id="expense_date" class="form-control" required value="{{ old('expense_date', $expense->expense_date) }}">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Update Expense</button>
                    <a href="{{ route('expenses.index') }}" class="btn btn-secondary">Back To List</a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
