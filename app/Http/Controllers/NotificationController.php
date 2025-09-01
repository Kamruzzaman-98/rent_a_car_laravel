<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Libraries\Core\File;
use Illuminate\Pagination\Paginator;

use App\Models\Notification;
use App\Models\CarUser;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::with('carUser')->get();
        return view('notifications.index', compact('notifications'));
    }

    public function create()
    {
        $carUsers = CarUser::all();
        return view('notifications.create', compact('carUsers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_user_id' => 'required|exists:car_users,id',
            'message' => 'required',
            'type' => 'required|max:50',
        ]);

        Notification::create($request->all());

        return redirect()->route('notifications.index');
    }

    public function show($id)
    {
        $notification = Notification::with('carUser')->findOrFail($id);
        return view('notifications.show', compact('notification'));
    }

    public function edit($id)
    {
        $notification = Notification::findOrFail($id);
        $carUsers = CarUser::all();
        return view('notifications.edit', compact('notification', 'carUsers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'car_user_id' => 'required|exists:car_users,id',
            'message' => 'required',
            'type' => 'required|max:50',
            'is_read' => 'required|boolean',
        ]);

        $notification = Notification::findOrFail($id);
        $notification->update($request->all());

        return redirect()->route('notifications.index');
    }

    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        return redirect()->route('notifications.index');
    }
}