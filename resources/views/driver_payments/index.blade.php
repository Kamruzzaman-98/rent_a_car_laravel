@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-white">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Driver Payments</h4>
        </div>
        <div class="card-body" style="color: #000000;">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
<!-- 
            <div class="mb-3">
                <a href="{{ route('driver-payments.create') }}" class="btn" style="background-color: #27548A; color: white;">
                    Add Payment
                </a>
            </div> -->

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" style="color: #222831;">
                    <thead style="color: #000000;">
                        <tr>
                            <th>ID</th>
                            <th>Driver</th>
                            <th>Assignment ID</th>
                            <th>Amount (TK)</th>
                            <th>Paid At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $payment)
                        <tr>
                            <td>{{ $payment->id }}</td>
                            <td>{{ $payment->driver->name ?? 'N/A' }}</td>
                            <td>{{ $payment->assignment_id }}</td>
                            <td>{{ number_format($payment->amount, 2) }}</td>
                            <td>{{ $payment->paid_at }}</td>
                            <td>
                                <a href="{{ route('driver-payments.show', $payment->id) }}" class="btn btn-sm" style="background-color: #27548A; color: white;">Show</a>
                                <a href="{{ route('driver-payments.edit', $payment->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>

                                <form action="{{ route('driver-payments.destroy', $payment->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this payment?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No payments found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
