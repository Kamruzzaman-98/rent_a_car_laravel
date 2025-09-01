<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\DriverPayment;
use App\Models\CarExpense;
use App\Models\Expense;

class ProfitController extends Controller
{
    public function index()
    {
        // Total income from successful payments
        $totalIncome = Payment::where('status', 'paid')->sum('amount');

        // Total expenses
        $driverExpense = DriverPayment::sum('amount');
        $carExpense = CarExpense::sum('amount');
        $otherExpense = Expense::sum('amount');

        $totalExpense = $driverExpense + $carExpense + $otherExpense;

        // Profit calculation
        $profit = $totalIncome - $totalExpense;

        // Pass the variables to the view (Blade)
        return view('dashboard.financial', [
            'totalIncome' => $totalIncome,
            'driverExpense' => $driverExpense,
            'carExpense' => $carExpense,
            'otherExpense' => $otherExpense,
            'totalExpense' => $totalExpense,
            'profit' => $profit,
        ]);
    }
}
