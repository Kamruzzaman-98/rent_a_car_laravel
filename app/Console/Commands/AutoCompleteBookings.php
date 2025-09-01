<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Carbon\Carbon;

class AutoCompleteBookings extends Command
{
    protected $signature = 'bookings:auto-complete';
    protected $description = 'Automatically mark bookings as completed if end_date has passed';

    public function handle()
    {
        $bookings = Booking::where('status', 'confirmed')
            ->where('end_date', '<', Carbon::now())
            ->get();

        foreach ($bookings as $booking) {
            $booking->status = 'completed';
            $booking->save();
            $this->info("Booking ID {$booking->id} marked as completed.");
        }

        $this->info('Auto complete check finished.');
        return 0;
    }
}
