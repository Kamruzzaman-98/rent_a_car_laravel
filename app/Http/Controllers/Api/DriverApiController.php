<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Driver;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class DriverApiController extends Controller
{
    public function index()
    {
        return response()->json(Driver::all());
    }

    public function show($id)
    {
        $driver = Driver::find($id);
        if (!$driver) {
            return response()->json(['message' => 'Driver not found'], 404);
        }
        return response()->json($driver);
    }


public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'license_number' => 'required|string|max:100',
        'photo' => 'nullable|file|mimes:jpg,jpeg,png',
        'license_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        'is_available' => 'nullable|in:1,0',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed.',
            'errors' => $validator->errors(),
        ], 422);
    }

    $data = $validator->validated();

   
    if ($request->hasFile('photo')) {
        $photo = $request->file('photo');
        $photoName = time() . '_photo.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('uploads/drivers'), $photoName);
        $data['photo'] = $photoName;
    }

    
    if ($request->hasFile('license_file')) {
        $license = $request->file('license_file');
        $licenseName = time() . '_license.' . $license->getClientOriginalExtension();
        $license->move(public_path('uploads/licenses'), $licenseName);
        $data['license_file'] = $licenseName;
    }

    
    $data['is_available'] = $request->has('is_available') && $request->input('is_available') == '1' ? 1 : 0;

   
    $driver = Driver::create($data);

    return response()->json([
        'success' => true,
        'message' => 'Driver created successfully.',
        'driver' => $driver,
    ], 201);
}

  
public function update(Request $request, $id)
{
    $driver = Driver::find($id);

    if (!$driver) {
        return response()->json([
            'success' => false,
            'message' => 'Driver not found.',
        ], 404);
    }

    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'license_number' => 'required|string|max:100',
        'photo' => 'nullable|file|mimes:jpg,jpeg,png',
        'license_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        'is_available' => 'nullable|in:1,0',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed.',
            'errors' => $validator->errors(),
        ], 422);
    }

    $data = $validator->validated();

    
    if ($request->hasFile('photo')) {
    
        if ($driver->photo && file_exists(public_path('uploads/drivers/' . $driver->photo))) {
            unlink(public_path('uploads/drivers/' . $driver->photo));
        }

        $photo = $request->file('photo');
        $photoName = time() . '_photo.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('uploads/drivers'), $photoName);
        $data['photo'] = $photoName;
    }

 
    if ($request->hasFile('license_file')) {
       
        if ($driver->license_file && file_exists(public_path('uploads/licenses/' . $driver->license_file))) {
            unlink(public_path('uploads/licenses/' . $driver->license_file));
        }

        $license = $request->file('license_file');
        $licenseName = time() . '_license.' . $license->getClientOriginalExtension();
        $license->move(public_path('uploads/licenses'), $licenseName);
        $data['license_file'] = $licenseName;
    }

    $data['is_available'] = $request->has('is_available') && $request->input('is_available') == '1' ? 1 : 0;

    $driver->update($data);

    return response()->json([
        'success' => true,
        'message' => 'Driver updated successfully.',
        'driver' => $driver,
    ], 200);
}



    public function destroy($id)
    {
        $driver = Driver::find($id);
        if (!$driver) {
            return response()->json(['message' => 'Driver not found'], 404);
        }

        $driver->delete();
        return response()->json(['message' => 'Driver deleted successfully']);
    }
}
