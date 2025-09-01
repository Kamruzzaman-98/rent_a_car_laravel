@extends('layouts.master')

@section('page')
<style>
    .bg-gradient-primary   { background: linear-gradient(45deg, #1e3c72, #2a5298); }
    .bg-gradient-success   { background: linear-gradient(45deg, #28a745, #1e7e34); }
    .bg-gradient-info      { background: linear-gradient(45deg, #17a2b8, #117a8b); }
    .bg-gradient-danger    { background: linear-gradient(45deg, #dc3545, #a71d2a); }
    .bg-gradient-warning   { background: linear-gradient(45deg, #ffc107, #e0a800); color: #212529 !important; }
    .bg-gradient-secondary { background: linear-gradient(45deg, #6c757d, #494f54); }
    .bg-gradient-dark      { background: linear-gradient(45deg, #343a40, #1d2124); }
    .bg-gradient-purple    { background: linear-gradient(45deg, #9b59b6, #be90d4); }

    .card-gradient {
        color: white;
        border: none;
        border-radius: 0.75rem;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        cursor: default;
        min-height: 160px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .card-gradient:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .card-body i {
        font-size: 3rem;
        margin-bottom: 0.75rem;
        opacity: 0.85;
    }

    .card-title {
        font-size: 1rem;
        text-transform: uppercase;
        margin-bottom: 0.25rem;
        font-weight: 600;
    }

    .card h3 {
        font-weight: 700;
        margin: 0;
    }
</style>

<div class="container py-4">
    <h2 class="mb-4 text-primary fw-bold text-center">📊 DASHBOARD</h2>

    @php
        $cards = [
            ['title' => 'Total Cars',          'value' => $totalCars,          'icon' => 'fas fa-warehouse',      'bg' => 'bg-gradient-info'],
            ['title' => 'Rented Cars',         'value' => $rentedCars,         'icon' => 'fas fa-car-side',       'bg' => 'bg-gradient-danger'],
            ['title' => 'Available Cars',      'value' => $availableCars,      'icon' => 'fas fa-car',            'bg' => 'bg-gradient-warning'],
            ['title' => 'Total Drivers',       'value' => $totalDrivers,       'icon' => 'fas fa-id-badge',       'bg' => 'bg-gradient-dark'],
            ['title' => 'Total Customers',     'value' => $totalCustomers,     'icon' => 'fas fa-users',          'bg' => 'bg-gradient-secondary'],
            ['title' => 'Confirmed Bookings',  'value' => $confirmedBookings,   'icon' => 'fas fa-check-circle',   'bg' => 'bg-gradient-success'],
            ['title' => 'Cancelled Bookings',  'value' => $cancelledBookings,   'icon' => 'fas fa-times-circle',   'bg' => 'bg-gradient-danger'],
            ['title' => 'Total Bookings',      'value' => $totalBookings,      'icon' => 'fas fa-clipboard-list', 'bg' => 'bg-gradient-purple'],
           
        ];
    @endphp

    <div class="row g-4">
        @foreach ($cards as $card)
        <div class="col-xl-3 col-md-4 col-sm-6 col-12">
            <div class="card card-gradient {{ $card['bg'] }}">
                <div class="card-body">
                    <i class="{{ $card['icon'] }}"></i>
                    <h5 class="card-title">{{ $card['title'] }}</h5>
                    <h3>{{ $card['value'] }}</h3>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
