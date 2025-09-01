<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarExpense extends Model
{
    protected $table = 'car_expenses';
    public $timestamps = false;

    protected $fillable = ['car_id', 'description', 'amount', 'expense_date'];

    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id');
    }
}
