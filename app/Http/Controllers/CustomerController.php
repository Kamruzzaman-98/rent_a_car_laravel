<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Libraries\Core\File;
use Illuminate\Pagination\Paginator;
use App\Models\Customer;
use App\Models\CarUser;



class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('user')->get();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        $carUsers = CarUser::all();
        return view('customers.create', compact('carUsers'));
    }


    public function store(Request $request)
    {
        $customer = new Customer();
        $customer->car_user_id = $request->car_user_id;
        $customer->phone = $request->phone;
        $customer->address = $request->address;
        $customer->license_number = $request->license_number;

        if ($request->hasFile('license_file')) {
            $filename = time() . '.' . $request->license_file->extension();
            $request->license_file->move(public_path('licenses'), $filename);
            $customer->license_file = $filename;
        }

        $customer->save();
        return redirect()->route('customers.index');
    }

    public function show($id)
    {
        $customer = Customer::findOrFail($id);
        $carUser = CarUser::find($customer->car_user_id); // related user

        return view('customers.show', compact('customer', 'carUser'));
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        $carUsers = CarUser::all();
        return view('customers.edit', compact('customer', 'carUsers'));
    }


    public function update(Request $request, Customer $customer)
    {
        $customer->car_user_id = $request->car_user_id;
        $customer->phone = $request->phone;
        $customer->address = $request->address;
        $customer->license_number = $request->license_number;

        if ($request->hasFile('license_file')) {
            $filename = time() . '.' . $request->license_file->extension();
            $request->license_file->move(public_path('licenses'), $filename);
            $customer->license_file = $filename;
        }

        $customer->save();
        return redirect()->route('customers.index');
    }

    public function confirm($id)
    {
        $customer = Customer::findOrFail($id);
        return view('customers.confirm', compact('customer'));
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index');
    }
}