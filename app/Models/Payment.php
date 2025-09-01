<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';
    public $timestamps = false;

    protected $fillable = [
        'booking_id',
        'amount',
        'payment_method',
        'status',
        'transaction_id',
        'paid_at',
    ];

    // Optional: Relationship
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
