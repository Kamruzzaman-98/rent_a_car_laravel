<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Libraries\Core\File;
use Illuminate\Pagination\Paginator;
use App\Models\CarExpense;
use App\Models\Car;


class CarExpenseController extends Controller
{
    public function index()
    {
        $expenses = CarExpense::with('car')->get();
        return view('car_expenses.index', compact('expenses'));
    }

    public function create()
    {
        $cars = Car::all();
        return view('car_expenses.create', compact('cars'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'description' => 'required',
            'amount' => 'required|numeric',
            'expense_date' => 'required|date',
        ]);

        CarExpense::create($request->all());
        return redirect()->route('car-expenses.index');
    }

    public function show($id)
    {
        $expense = CarExpense::with('car')->findOrFail($id);
        return view('car_expenses.show', compact('expense'));
    }

    public function edit($id)
    {
        $expense = CarExpense::findOrFail($id);
        $cars = Car::all();
        return view('car_expenses.edit', compact('expense', 'cars'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'description' => 'required',
            'amount' => 'required|numeric',
            'expense_date' => 'required|date',
        ]);

        $expense = CarExpense::findOrFail($id);
        $expense->update($request->all());

        return redirect()->route('car-expenses.index');
    }

    public function destroy($id)
    {
        CarExpense::destroy($id);
        return redirect()->route('car-expenses.index');
    }
}