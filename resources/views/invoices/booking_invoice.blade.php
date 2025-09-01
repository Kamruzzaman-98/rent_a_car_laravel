@extends('layouts.master')

@section('page')
<style>
/* Same styles as before */
.invoice-wrapper {
  background: #fff;
  border: 1px solid #d1d1d1;
  border-radius: 8px;
  padding: 25px;
  margin-bottom: 35px;
  color: #000;
}
.section-title {
  font-weight: 600;
  font-size: 17px;
  color: #023e8a;
  margin: 20px 0 10px;
  padding-bottom: 6px;
  border-bottom: 2px solid #90e0ef;
}
.details-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 25px;
}
.details-table th,
.details-table td {
  border: 1px solid #dee2e6;
  padding: 10px;
  font-size: 14px;
}
.details-table th {
  background-color: #caf0f8;
  color: #023e8a;
}
.print-btn {
  background-color: #0077b6;
  color: #fff;
  padding: 10px 16px;
  font-size: 14px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
.print-btn:hover {
  background-color: #005f8f;
}
@media print {
  .print-btn, .btn-back {
    display: none;
  }
  body {
    background: white;
    margin: 0;
  }
}
</style>

<div class="container">
  <div class="invoice-wrapper shadow">
    <!-- Header -->
    <div class="text-center mb-4">
      <h2 style="color: #27548A;">Rent-A-Car Invoice</h2>
      <p><strong>Booking ID:</strong> {{ $booking->id }}</p>
      <p><strong>Booking Date:</strong> {{ \Carbon\Carbon::parse($booking->created_at)->format('d F, Y') }}</p>
      <p>
        <strong>Status:</strong>
        <span class="badge 
          @if($booking->status === 'completed') bg-success
          @elseif($booking->status === 'pending') bg-warning
          @elseif($booking->status === 'cancelled') bg-danger
          @elseif($booking->status === 'confirmed') bg-success
          @else bg-secondary @endif" 
          style="color: white;">
          {{ ucfirst($booking->status) }}
        </span>
      </p>
    </div>

    <!-- Customer Details -->
    <div class="section-title">Customer Information</div>
    <table class="details-table">
      <tr>
        <th>Name</th>
        <td>{{ $booking->customer->carUser->name ?? 'N/A' }}</td>
        <th>Phone</th>
        <td>{{ $booking->customer->phone ?? 'N/A' }}</td>
      </tr>
    </table>

    <!-- Driver Details -->
    <div class="section-title">Driver Information</div>
    <table class="details-table">
      <tr>
        <th>Name</th>
        <td>{{ $booking->driver->name ?? 'No Driver Assigned' }}</td>
        <th>Phone</th>
        <td>{{ $booking->driver->phone ?? 'N/A' }}</td>
      </tr>
    </table>

    <!-- Trip Info -->
    <div class="section-title">Trip Details</div>
    <table class="details-table">
      <tr>
        <th>From</th>
        <td>{{ $booking->from_location ?? 'N/A' }}</td>
        <th>To</th>
        <td>{{ $booking->to_location ?? 'N/A' }}</td>
      </tr>
      <tr>
        <th>Car</th>
        <td>{{ $booking->car->name ?? 'N/A' }}</td>
        <th>License Plate</th>
        <td>{{ $booking->car->license_plate ?? 'N/A' }}</td>
      </tr>
      <tr>
        <th>Start Date</th>
        <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d M, Y') }}</td>
        <th>End Date</th>
        <td>{{ \Carbon\Carbon::parse($booking->end_date)->format('d M, Y') }}</td>
      </tr>
    </table>

   <!-- Payment Summary -->
<div class="section-title">Payment Summary</div>
<table class="details-table">
  <tr>
    <th>Description</th>
    <th class="text-start">Amount (Tk)</th>
  </tr>
  <tr>
    <td>Base Price</td>
    <td class="text-start">{{ number_format($base_price) }}</td>
  </tr>
  <tr>
    <td>Driver Fee</td>
    <td class="text-start">{{ number_format($driver_fee) }}</td>
  </tr>
  <tr>
    <td>Taxes & Fees</td>
    <td class="text-start">{{ number_format($taxes) }}</td>
  </tr>
  <tr>
    <th>Grand Total</th>
    <th class="text-start">{{ number_format($total_price) }}</th>
  </tr>
  <tr>
    <td class="text-start text-danger fw-bold">Due</td>
    <td class="text-start text-danger fw-bold">{{ number_format($due) }} </td>
  </tr>
  <tr>
    <th>Total Paid</th>
    <th class="text-start text-success fw-bold">{{ number_format($total_paid) }} Tk</th>
  </tr>
</table>

    <!-- Buttons -->
    <div class="d-flex justify-content-between">
      <button onclick="window.print()" class="print-btn">Print Invoice</button>
      <a href="{{ route('bookings.index') }}" class="btn btn-secondary btn-back">Back to List</a>
    </div>
  </div>
</div>
@endsection
