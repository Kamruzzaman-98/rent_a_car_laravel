@extends('layouts.master')

@section('page')
<div class="container">
    <!-- Card for Payments Listing -->
    <div class="card shadow text-white">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Payments</h4>
        </div>
        <div class="card-body">
            <!-- Action Button -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('payments.create') }}" class="btn" style="background-color: #27548A; color: white;">Create New Payment</a>
            </div>

            <!-- Payments Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" style="color: #222831;">
                    <thead style="color: #000000;">
                        <tr>
                            <th>Booking ID</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Transaction ID</th>
                            <th>Status</th>
                            <th>Paid At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $payment)
                        <tr>
                            <td>{{ $payment->booking_id }}</td>
                            <td>{{ number_format($payment->amount, 2) }} Tk</td>
                            <td>{{ $payment->payment_method }}</td>
                            <td>{{ $payment->transaction_id ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $status = strtolower($payment->status);
                                    $badgeClass = 'badge bg-secondary';
                                    if ($status === 'paid') $badgeClass = 'badge bg-success';
                                    elseif ($status === 'failed') $badgeClass = 'badge bg-danger';
                                    elseif ($status === 'refunded') $badgeClass = 'badge bg-danger';
                                @endphp
                                <span class="{{ $badgeClass }}">{{ ucfirst($status) }}</span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($payment->paid_at)->format('d M Y, h:i A') }}</td>
                            <td>
                                <a href="{{ route('payments.show', $payment->id) }}" class="btn btn-sm" style="background-color: #27548A; color: white;">Show</a>
                                <a href="{{ route('payments.edit', $payment->id) }}" class="btn btn-sm btn-warning text-white mx-1">Edit</a>

                                @if($payment->status === 'paid')
                                    <form action="{{ route('payments.refund', $payment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to mark this payment as refunded?');">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Refunded</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No payments found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
