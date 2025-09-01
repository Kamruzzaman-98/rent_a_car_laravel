<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarCategory extends Model
{
    protected $table = 'car_categories';

    protected $fillable = [
        'name',
        'description',
    ];

    public $timestamps = false;
}
