<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Libraries\Core\File;
use Illuminate\Pagination\Paginator;
use App\Models\DriverPayment;
use App\Models\Driver;
use App\Models\DriverAssignment;


class DriverPaymentController extends Controller
{

    public function index()
    {
        $payments = DriverPayment::with(['driver', 'assignment'])->orderBy('id', 'desc')->get();
        return view('driver_payments.index', compact('payments'));
    }

    
    public function create()
    {
        $drivers = Driver::all();
        $assignments = DriverAssignment::all();
        return view('driver_payments.create', compact('drivers', 'assignments'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'assignment_id' => 'required|exists:driver_assignments,id',
            'amount' => 'required|numeric|min:0',
        ]);

        DriverPayment::create([
            'driver_id' => $request->driver_id,
            'assignment_id' => $request->assignment_id,
            'amount' => $request->amount,
        ]);

        return redirect()->route('driver-payments.index');
    }

    
    public function show($id)
    {
        $payment = DriverPayment::with(['driver', 'assignment'])->findOrFail($id);
        return view('driver_payments.show', compact('payment'));
    }


    public function edit($id)
    {
        $payment = DriverPayment::findOrFail($id);
        $drivers = Driver::all();
        $assignments = DriverAssignment::all();
        return view('driver_payments.edit', compact('payment', 'drivers', 'assignments'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'assignment_id' => 'required|exists:driver_assignments,id',
            'amount' => 'required|numeric|min:0',
        ]);

        $payment = DriverPayment::findOrFail($id);
        $payment->update([
            'driver_id' => $request->driver_id,
            'assignment_id' => $request->assignment_id,
            'amount' => $request->amount,
        ]);

        return redirect()->route('driver-payments.index');
    }


    public function destroy($id)
    {
        $payment = DriverPayment::findOrFail($id);
        $payment->delete();

        return redirect()->route('driver-payments.index');
    }
}