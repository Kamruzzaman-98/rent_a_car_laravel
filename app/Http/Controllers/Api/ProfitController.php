<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\DriverPayment;
use App\Models\CarExpense;
use App\Models\Expense;

class ProfitController extends Controller
{
    public function summary()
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

        return response()->json([
            'total_income' => $totalIncome,
            'driver_expense' => $driverExpense,
            'car_expense' => $carExpense,
            'other_expense' => $otherExpense,
            'total_expense' => $totalExpense,
            'profit' => $profit,
        ]);
    }
}
