<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverPayment extends Model
{
    protected $table = 'driver_payments';

    public $timestamps = false;

    protected $fillable = [
        'driver_id',
        'assignment_id',
        'amount',
        'paid_at',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function assignment()
    {
        return $this->belongsTo(DriverAssignment::class, 'assignment_id');
    }
}
