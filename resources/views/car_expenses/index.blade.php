@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-dark">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Car Expenses List</h4>
        </div>
        <div class="card-body" style="color: #000000;">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-3">
                <a href="{{ route('car-expenses.create') }}" class="btn" style="background-color: #27548A; color: white;">
                    Add New Expense
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" style="color: #222831;">
                    <thead style="color: #000000;">
                        <tr>
                            <th>ID</th>
                            <th>Car</th>
                            <th>Description</th>
                            <th>Amount (TK)</th>
                            <th>Date</th>
                            <th style="width: 200px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr>
                                <td>{{ $expense->id }}</td>
                                <td>{{ $expense->car->name ?? 'N/A' }}</td>
                                <td>{{ $expense->description }}</td>
                                <td>{{ number_format($expense->amount, 2) }}</td>
                                <td>{{ $expense->expense_date }}</td>
                                <td>
                                    <a href="{{ route('car-expenses.show', $expense->id) }}" class="btn btn-sm" style="background-color: #27548A; color: white;">Show</a>
                                    <a href="{{ route('car-expenses.edit', $expense->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                                    <form action="{{ route('car-expenses.destroy', $expense->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure to delete this expense?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No expenses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
