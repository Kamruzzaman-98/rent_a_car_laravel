<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CarUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class CarUserApiController extends Controller
{
    public function index()
    {
        return response()->json(CarUser::all());
    }

    public function show($id)
    {
        $carUser = CarUser::find($id);
        if (!$carUser) {
            return response()->json(['message' => 'User not found'], 404);
        }
        return response()->json($carUser);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:car_users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,staff,customer',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $carUser = CarUser::create($validated);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $carUser
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $carUser = CarUser::find($id);
        if (!$carUser) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:car_users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,staff,customer',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $carUser->update($validated);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $carUser
        ]);
    }

        public function destroy($id)
        {
            $carUser = CarUser::find($id);
            if (!$carUser) {
                return response()->json(['message' => 'User not found'], 404);
            }

            $carUser->delete();

            return response()->json(['message' => 'User deleted successfully']);
        }

}
