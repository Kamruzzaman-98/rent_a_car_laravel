<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;
use Illuminate\Support\Facades\DB;

    class CarApiController extends Controller
    {

        public function index()
    {
        $cars = DB::table('cars')
            ->join('car_categories', 'car_categories.id', '=', 'cars.category_id')
            ->select(
                'cars.id',
                'cars.name',
                'car_categories.name as category_name',
                'cars.license_plate',
                'cars.status',
                'cars.image',
                'cars.price_per_day'
            )
            ->get();

        foreach ($cars as $car) {
        $car->image_url = asset('car_images/' . $car->image);
        }

        return response()->json($cars);
    }




    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'license_plate' => 'required',
            'status' => 'required',
            'price_per_day' => 'required|numeric',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('car_images'), $filename);
            $validated['image'] = $filename;
        }

        $car = Car::create($validated);

        return response()->json(['car' => $car], 201);
    }


    
    public function show($id)
    {
        $car = DB::table('cars')
            ->where('cars.id', $id)
            ->join('car_categories', 'car_categories.id', '=', 'cars.category_id')
            ->select(
                'cars.*',
                'car_categories.name as category_name'
            )
            ->first();

        return response()->json($car);
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'category_id' => 'required|integer',
            'license_plate' => 'required|string',
            'status' => 'required|string',
            'price_per_day' => 'required|numeric',
            'image' => 'nullable|image|max:2048',
        ]);

        $car = Car::findOrFail($id);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('car_images'), $filename);
            $validated['image'] = $filename;
        }

        $car->update($validated);

        return response()->json(['car' => $car]);
    }


    
            public function destroy($id)
        {
            $car = Car::findOrFail($id);
            $car->delete();

            return response()->json(['message' => 'Car deleted']);
        }

       
        //Search Car.........

        public function availableCars(Request $request)
    {
    $request->validate([
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ]);

    $bookedCarIds = DB::table('bookings')
        ->where('status', '!=', 'cancelled')
        ->where(function ($query) use ($request) {
            $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                  ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                  ->orWhere(function ($q) use ($request) {
                      $q->where('start_date', '<=', $request->start_date)
                        ->where('end_date', '>=', $request->end_date);
                  });
        })
        ->pluck('car_id');

    $availableCars = Car::whereNotIn('id', $bookedCarIds)
                        ->where('status', 'Available')
                        ->get();

    return response()->json($availableCars);
    }

   

}
