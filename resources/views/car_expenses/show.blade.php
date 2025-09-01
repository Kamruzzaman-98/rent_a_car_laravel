@extends('layouts.master')

@section('page')
<div class="container">
    <!-- Card for Expense Details -->
    <div class="card shadow text-dark"> <!-- Dark text for card content -->
        <div class="card-header" style="background-color: #27548A;"> <!-- Blue background -->
            <h4 class="mb-0" style="color: white;">Expense Details</h4> <!-- White text -->
        </div>
        <div class="card-body" style="color: #000000;">
            <div class="table-responsive">
                <table class="table table-bordered" style="color: #000000;">
                    <tbody>
                        <tr>
                            <th style="width: 30%;">Car</th>
                            <td>{{ $expense->car->name ?? 'N/A' }}</td>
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
                            <th>Date</th>
                            <td>{{ $expense->expense_date }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <a href="{{ route('car-expenses.index') }}" class="btn" style="background-color: #27548A; color: white;">Back to List</a>
        </div>
    </div>
</div>
@endsection
