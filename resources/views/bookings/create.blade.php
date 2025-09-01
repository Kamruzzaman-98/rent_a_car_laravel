@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #27548A;">
            <h4 class="mb-0">Create New Booking</h4>
        </div>

        <div class="card-body" style="color: #000000;">
            <form action="{{ route('bookings.store') }}" method="POST">
                @csrf

                {{-- Hidden Price per Day --}}
                <input type="hidden" id="price_per_day" name="price_per_day" value="{{ old('price_per_day', $price_per_day ?? 0) }}">

                <div class="mb-3">
                    <label for="car_id" class="form-label">Car:</label>
                    <select name="car_id" id="car_id" class="form-select" required>
                        <option value="">Select Car</option>
                        @foreach($cars as $car)
                            <option value="{{ $car->id }}" data-name="{{ $car->name }}"
                                {{ (old('car_id', $car_id ?? '') == $car->id) ? 'selected' : '' }}>
                                {{ $car->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="customer_id" class="form-label">Customer:</label>
                    <select name="customer_id" id="customer_id" class="form-select" required>
                        <option value="" disabled selected>Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->customer_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="driver_id" class="form-label">Driver (optional):</label>
                    <select name="driver_id" id="driver_id" class="form-select">
                        <option value="">No Driver Needed</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="from_location" class="form-label">From Location:</label>
                    <input type="text" name="from_location" id="from_location" class="form-control" value="{{ old('from_location') }}" required>
                </div>

                <div class="mb-3">
                    <label for="to_location" class="form-label">To Location:</label>
                    <input type="text" name="to_location" id="to_location" class="form-control" value="{{ old('to_location') }}" required>
                </div>

                <div class="mb-3">
                    <label for="start_date" class="form-label">Start Date:</label>
                    <input type="date" name="start_date" id="start_date" class="form-control"
                           value="{{ old('start_date', $start_date ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label for="end_date" class="form-label">End Date:</label>
                    <input type="date" name="end_date" id="end_date" class="form-control"
                           value="{{ old('end_date', $end_date ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status:</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="total_price" class="form-label">Total Fare (TK):</label>
                    <input type="number" name="total_price" id="total_price" class="form-control"
                           step="0.01" required readonly
                           value="{{ old('total_price', $total_price ?? 0) }}">
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">Save Booking</button>
                    <a href="{{ route('bookings.index') }}" class="btn text-white" style="background-color: #27548A;">Back to List</a>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JavaScript for auto fill and calculation --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const carSelect = document.getElementById('car_id');
        const carNameInput = document.getElementById('car_name');

        // Update car name input when car select changes
        function updateCarName() {
            const selectedOption = carSelect.options[carSelect.selectedIndex];
            carNameInput.value = selectedOption ? selectedOption.getAttribute('data-name') || '' : '';
        }

        carSelect.addEventListener('change', updateCarName);
        updateCarName(); // initial call on page load

        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');
        const priceInput = document.getElementById('price_per_day');
        const totalInput = document.getElementById('total_price');

        // Calculate total price based on dates and price per day
        function calculateTotalPrice() {
            const start = new Date(startInput.value);
            const end = new Date(endInput.value);
            const price = parseFloat(priceInput.value);

            if (startInput.value && endInput.value && !isNaN(price)) {
                const days = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;
                if (days > 0) {
                    const total = days * price;
                    totalInput.value = total.toFixed(2);
                } else {
                    totalInput.value = '';
                }
            }
        }

        startInput.addEventListener('change', calculateTotalPrice);
        endInput.addEventListener('change', calculateTotalPrice);
        calculateTotalPrice(); // initial call on page load
    });
</script>
@endsection
