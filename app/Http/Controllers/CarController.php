<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Libraries\Core\File;
use Illuminate\Pagination\Paginator;
use App\Models\CarCategory;
use App\Models\Car;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::with('category')->get();
        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        $categories = CarCategory::all();
        return view('cars.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $car = new Car($request->all());

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('car_images'), $filename);
            $car->image = $filename;
        }

        $car->save();
        return redirect()->route('cars.index');
    }


 
    public function show($id)
{
    $car = Car::with('category')->find($id);

    if (!$car) {
        abort(404, 'Car not found');
    }

    return view('cars.show', compact('car'));
}


    public function edit($id)
    {
        $car = Car::find($id);
        $categories = CarCategory::all();
        return view('cars.edit', compact('car', 'categories'));
    }

    public function update(Request $request, Car $car)
    {
        $car->fill($request->all());

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('car_images'), $filename);
            $car->image = $filename;
        }

        $car->save();
        return redirect()->route('cars.index');
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return redirect()->route('cars.index');
    }



}