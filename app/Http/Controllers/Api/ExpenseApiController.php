<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;

class ExpenseApiController extends Controller
{
    public function index()
    {
        return response()->json(Expense::all());
    }

    public function show($id)
    {
        $expense = Expense::find($id);
        if (!$expense) {
            return response()->json(['message' => 'Expense not found'], 404);
        }
        return response()->json($expense);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_date' => 'required|date',
            'category' => 'required|string|max:100',
            'description'=> 'required|string|max:255',
            'amount' => 'required|numeric',
            'note' => 'nullable|string'
        ]);

        $expense = Expense::create($validated);
        return response()->json($expense, 201);
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::find($id);
        if (!$expense) {
            return response()->json(['message' => 'Expense not found'], 404);
        }

        $validated = $request->validate([
            'expense_date' => 'sometimes|required|date',
            'category' => 'sometimes|required|string|max:100',
            'amount' => 'sometimes|required|numeric',
            'description'=> 'required|string|max:255',
            'note' => 'nullable|string'
        ]);

        $expense->update($validated);
        return response()->json($expense);
    }

    public function destroy($id)
    {
        $expense = Expense::find($id);
        if (!$expense) {
            return response()->json(['message' => 'Expense not found'], 404);
        }

        $expense->delete();
        return response()->json(['message' => 'Expense deleted successfully']);
    }
}
