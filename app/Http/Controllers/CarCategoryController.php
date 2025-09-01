<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Libraries\Core\File;
use Illuminate\Pagination\Paginator;
use App\Models\Car;
use App\Models\CarCategory;


class CarCategoryController extends Controller
{

    public function index()
    {
        $carCategories = CarCategory::all();
        return view("car_category.index", ["carCategories" => $carCategories]);
    }

    public function create()
    {
        return view("car_category.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $carCategory = new CarCategory();
        $carCategory->name = $request->name;
        $carCategory->description = $request->description;
        $carCategory->save();

        return redirect("car-categories");
    }

    public function show($id)
    {
        $carCategory = CarCategory::findOrFail($id);
        return view("car_category.show", ["carCategory" => $carCategory]);
    }


    public function edit($id)
    {
        $carCategory = CarCategory::findOrFail($id);
        return view("car_category.edit", ["carCategory" => $carCategory]);
    }


    public function update(Request $request, CarCategory $carCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $carCategory->name = $request->name;
        $carCategory->description = $request->description;
        $carCategory->update();

        return redirect("car-categories");
    }


    public function confirm($id)
    {
        $carCategory = CarCategory::findOrFail($id);
        return view("car_category.confirm", ["carCategory" => $carCategory]);
    }


    public function destroy(CarCategory $carCategory)
    {
        $carCategory->delete();
        return redirect("car-categories");
    }
}