<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    public $timestamps = false;

    protected $fillable = [
        'car_user_id',
        'message',
        'type',
        'is_read'
    ];

    public function carUser()
    {
        return $this->belongsTo(CarUser::class, 'car_user_id');
    }
}
