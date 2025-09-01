<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';
     public $timestamps = false;
    protected $fillable = [
        'customer_id',
        'car_id',
        'from_location',
        'to_location',
        'start_date',
        'end_date',
        'status',
        'total_price'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id');
    }
    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }
         //
    public function driverAssignment()
    {
    return $this->hasOne(DriverAssignment::class);
    }
}
