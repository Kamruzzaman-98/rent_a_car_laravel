<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverAssignment extends Model
{
    protected $table = 'driver_assignments';
    public $timestamps = false;

    protected $fillable = ['driver_id', 'booking_id'];

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
        public function car()
    {
        return $this->belongsTo(Car::class, 'car_id');
    }
}
