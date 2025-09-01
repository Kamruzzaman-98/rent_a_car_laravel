<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CarExpense;

class CarExpenseApiController extends Controller
{
    public function index()
    {
        return response()->json(CarExpense::with('car')->get());
    }

    public function show($id)
    {
        $expense = CarExpense::with('car')->find($id);
        if (!$expense) {
            return response()->json(['message' => 'Car expense not found'], 404);
        }
        return response()->json($expense);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id' => 'required|integer',
            'description' => 'nullable|string',
            'amount' => 'required|numeric',
            'expense_date' => 'required|date',
        ]);

        $expense = CarExpense::create($validated);
        return response()->json($expense, 201);
    }

    public function update(Request $request, $id)
    {
        $expense = CarExpense::find($id);
        if (!$expense) {
            return response()->json(['message' => 'Car expense not found'], 404);
        }

        $validated = $request->validate([
            'car_id' => 'sometimes|required|integer',
            'expense_date' => 'sometimes|required|date',
            'description' => 'nullable|string',
            'amount' => 'sometimes|required|numeric',
        ]);

        $expense->update($validated);
        return response()->json($expense);
    }

    public function destroy($id)
    {
        $expense = CarExpense::find($id);
        if (!$expense) {
            return response()->json(['message' => 'Car expense not found'], 404);
        }

        $expense->delete();
        return response()->json(['message' => 'Car expense deleted successfully']);
    }
}
