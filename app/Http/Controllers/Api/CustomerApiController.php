<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerApiController extends Controller
    {
    
    public function index()
    {
        $customers = Customer::with('user')->get();
        return response()->json($customers);
    }


    public function show($id)
    {
        $customer = Customer::with('user')->find($id);
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }
        return response()->json($customer);
    }


   

    public function store(Request $request)
    {
    $rules = [
        'car_user_id' => 'required|integer',
        'phone' => 'required|string',
        'address' => 'required|string',
    ];

    if ($request->filled('license_number')) {
        $rules['license_number'] = 'required|string';
        $rules['license_file'] = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048';
    }

    $validated = $request->validate($rules);

   
    if ($request->hasFile('license_file')) {
        $file = $request->file('license_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('licenses'), $filename);
        $validated['license_file'] = $filename;
    }

    $customer = Customer::create($validated);

    return response()->json(['customer' => $customer], 201);
    }


  

    public function update(Request $request, $id)
    {
    $rules = [
        'car_user_id' => 'required|integer',
        'phone' => 'required|string',
        'address' => 'required|string',
    ];

    if ($request->filled('license_number')) {
        $rules['license_number'] = 'required|string';
        $rules['license_file'] = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048';
    }

    $validated = $request->validate($rules);

    if ($request->hasFile('license_file')) {
        $file = $request->file('license_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('licenses'), $filename);
        $validated['license_file'] = $filename;
    }

    $customer = Customer::findOrFail($id);
    $customer->update($validated);

    return response()->json(['customer' => $customer]);
    }   


 
    public function destroy($id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        $customer->delete();
        return response()->json(['message' => 'Customer deleted successfully']);
    }
}
