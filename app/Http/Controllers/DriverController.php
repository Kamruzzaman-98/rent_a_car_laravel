<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Libraries\Core\File;
use Illuminate\Pagination\Paginator;
use App\Models\Driver;


class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::all();
        return view('drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('drivers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'license_number' => 'required',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png',
            'license_file' => 'nullable|file|mimes:pdf,jpg,png',
             $data['is_available'] = $request->input('is_available', 0),
        ]);

        // Handle photo
        if ($request->hasFile('photo')) {
            $photoName = time() . '_photo.' . $request->photo->extension();
            $request->photo->move(public_path('uploads/drivers'), $photoName);
            $data['photo'] = $photoName;
        }

        // Handle license file
        if ($request->hasFile('license_file')) {
            $licenseName = time() . '_license.' . $request->license_file->extension();
            $request->license_file->move(public_path('uploads/licenses'), $licenseName);
            $data['license_file'] = $licenseName;
        }

        $data['is_available'] = $request->has('is_available');

        Driver::create($data);
        return redirect()->route('drivers.index');
    }

    public function show($id)
    {
        $driver = Driver::findOrFail($id);
        return view('drivers.show', compact('driver'));
    }

    public function edit($id)
    {
        $driver = Driver::findOrFail($id);
        return view('drivers.edit', compact('driver'));
    }

    public function update(Request $request, $id)
    {
        $driver = Driver::findOrFail($id);

        $data = $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'license_number' => 'required',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png',
            'license_file' => 'nullable|file|mimes:pdf,jpg,png',
            $data['is_available'] = $request->input('is_available', 0),
        ]);

        if ($request->hasFile('photo')) {
            $photoName = time() . '_photo.' . $request->photo->extension();
            $request->photo->move(public_path('uploads/drivers'), $photoName);
            $data['photo'] = $photoName;
        }

        if ($request->hasFile('license_file')) {
            $licenseName = time() . '_license.' . $request->license_file->extension();
            $request->license_file->move(public_path('uploads/licenses'), $licenseName);
            $data['license_file'] = $licenseName;
        }

        $data['is_available'] = $request->has('is_available');

        $driver->update($data);
        return redirect()->route('drivers.index');
    }

    public function destroy($id)
    {
        $driver = Driver::findOrFail($id);
        $driver->delete();
        return redirect()->route('drivers.index');
    }
}