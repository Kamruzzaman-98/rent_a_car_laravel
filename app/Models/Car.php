<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $table = 'cars';
    public $timestamps = false; // since you're not using updated_at

    protected $fillable = [
        'name', 'category_id', 'license_plate', 'status', 'image', 'price_per_day'
    ];

    public function category()
    {
        return $this->belongsTo(CarCategory::class, 'category_id');
    }
}
