<?php

namespace App\Observers;

use App\Models\Booking;
use App\Models\Car;
use Illuminate\Support\Facades\Log;

class BookingObserver
{
    // Use updating() event to detect status changes
    public function updating(Booking $booking)
    {
        // Check if status field is changed
        if ($booking->isDirty('status')) {
            Log::info('Booking status changing', [
                'booking_id' => $booking->id,
                'new_status' => $booking->status,
            ]);

            // When booking is confirmed, set car status to rented
            if ($booking->status === 'confirmed') {
                $car = Car::find($booking->car_id);
                if ($car) {
                    $car->status = 'rented';
                    $car->save();
                    Log::info('Car status set to rented', ['car_id' => $car->id]);
                }
            }

            // When booking is cancelled, set car status to available
            if ($booking->status === 'cancelled') {
                $car = Car::find($booking->car_id);
                if ($car) {
                    $car->status = 'available';
                    $car->save();
                    Log::info('Car status set to available', ['car_id' => $car->id]);
                }
            }
        }
    }
}
