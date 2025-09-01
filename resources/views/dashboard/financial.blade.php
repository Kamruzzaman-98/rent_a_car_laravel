@extends('layouts.master')

@section('page')
<style>
    .dashboard-title {
        text-align: center;
        color: #28a745;
        font-weight: bold;
        margin-bottom: 40px;
        font-size: 2rem;
    }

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
        font-size: 1.6rem;
    }

    /* Adjusted Color Gradient Sequence */
    .gradient-orange   { background: linear-gradient(45deg, #f39c12, #f8c471); }  
    .gradient-amber    { background: linear-gradient(45deg, #ff9800, #f6b93b); }  
    .gradient-blue     { background: linear-gradient(45deg, #4a90e2, #74b9ff); }  
    .bg-gradient-success   { background: linear-gradient(45deg, #28a745, #1e7e34); } 
    .gradient-red      { background: linear-gradient(45deg, #e74c3c, #ff7675); }  
    .bg-gradient-danger    { background: linear-gradient(45deg, #dc3545, #a71d2a); }
</style>

<div class="container py-4">
    <h2 class="dashboard-title">💹 Profit Summary</h2>

    @php
        $cards = [
            ['title' => 'Total Income',     'value' => '৳' . number_format($totalIncome),   'icon' => 'fas fa-credit-card', 'class' => 'gradient-blue'],
            ['title' => 'Car Expenses',     'value' => '৳' . number_format($carExpense),    'icon' => 'fas fa-tools',        'class' => 'gradient-red'],
            ['title' => 'Other Expenses',   'value' => '৳' . number_format($otherExpense),  'icon' => 'fas fa-receipt',      'class' => 'gradient-orange'],
            ['title' => 'Driver Payments',  'value' => '৳' . number_format($driverExpense), 'icon' => 'fas fa-user-cog',     'class' => 'gradient-amber'],
            ['title' => 'Total Expenses',   'value' => '৳' . number_format($totalExpense),  'icon' => 'fas fa-calculator',   'class' => 'bg-gradient-danger'],
            ['title' => 'Net Profit',       'value' => '৳' . number_format($profit),        'icon' => 'fas fa-chart-line',   'class' => 'bg-gradient-success'],
        ];
    @endphp

    <div class="row g-4">
        @foreach ($cards as $card)
        <div class="col-xl-3 col-md-4 col-sm-6 col-12">
            <div class="card card-gradient {{ $card['class'] }}">
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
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
