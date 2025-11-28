<?php

namespace App\Observers;

use App\Models\ApartmentBooking;
use App\Models\ApartmentBookingBreakdown;
use App\Utils\Constants;
use Carbon\Carbon;

class ApartmentBookingObserver
{

    public function created(ApartmentBooking $booking)
    {

    }

    public function updated(ApartmentBooking $booking)
    {
        if($booking->status === Constants::BOOKED) {
            ApartmentBookingBreakdown::repo()->updateByWhereClauses(['booking_id' => $booking->id], ['status' => Constants::BOOKED]);
        }
    }
}
