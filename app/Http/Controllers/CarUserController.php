<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Libraries\Core\File;
use Illuminate\Pagination\Paginator;
use App\Models\CarUser;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;

class CarUserController extends Controller
{
    public function index()
    {
        $users = CarUser::all();
        return view('car_user.index', compact('users'));
    }

    public function create()
    {
        return view('car_user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:car_users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,staff,customer',
        ]);

        CarUser::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('car-users.index');
    }

    public function show(CarUser $carUser)
    {
        return view('car_user.show', compact('carUser'));
    }

    public function edit(CarUser $carUser)
    {
        return view('car_user.edit', compact('carUser'));
    }

    public function update(Request $request, CarUser $carUser)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:car_users,email,' . $carUser->id,
            'role' => 'required|in:admin,staff,customer',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8']);
            $data['password'] = Hash::make($request->password);
        }

        $carUser->update($data);

        return redirect()->route('car-users.index');
    }

    public function destroy(CarUser $carUser)
    {
        DB::beginTransaction();

        try {
            // If you have any related data to delete, do here. 
            // Example: Customer::where('car_user_id', $carUser->id)->delete();

            $carUser->delete();

            DB::commit();

            return redirect()->route('car-users.index');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Delete failed: ' . $e->getMessage());
        }
    }
}