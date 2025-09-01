@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-dark">
        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Expense Details</h4>
        </div>
        <div class="card-body" style="color: #000000;">

            <div class="table-responsive">
                <table class="table table-bordered" style="color: #000000;">
                    <tbody>
                        <tr>
                            <th style="width: 30%;">ID</th>
                            <td>{{ $expense->id }}</td>
                        </tr>
                        <tr>
                            <th>Category</th>
                            <td>{{ $expense->category }}</td>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <td>{{ $expense->description }}</td>
                        </tr>
                        <tr>
                            <th>Amount</th>
                            <td>{{ $expense->amount }}</td>
                        </tr>
                        <tr>
                            <th>Expense Date</th>
                            <td>{{ $expense->expense_date }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <a href="{{ route('expenses.index') }}" class="btn" style="background-color: #27548A; color: white;">Back to List</a>

        </div>
    </div>
</div>
@endsection
