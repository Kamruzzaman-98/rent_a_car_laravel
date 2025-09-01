<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';
    public $timestamps = false;

    protected $fillable = [
        'car_user_id', 'phone', 'address', 'license_number', 'license_file'
    ];

    public function user()
    {
        return $this->belongsTo(CarUser::class, 'car_user_id');
    }
    public function carUser()
{
    return $this->belongsTo(CarUser::class, 'car_user_id');
}
}
