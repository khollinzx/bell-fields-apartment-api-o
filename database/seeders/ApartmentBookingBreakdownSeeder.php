<?php

namespace Database\Seeders;

use App\Models\Apartment;
use App\Models\ApartmentBooking;
use App\Utils\Utils;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Ramsey\Uuid\Uuid;

class ApartmentBookingBreakdownSeeder extends Seeder
{
    protected string $table = 'apartment_booking_breakdowns';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $fake = Faker::create();
        $bookings = ApartmentBooking::all();
        foreach ($bookings as $booking) {

            for ($i = 0; $i < $booking->duration; $i++) {
                DB::table($this->table)->insert([
                    [
                        'booking_id' => $booking->id,
                        'apartment_id' => $booking->apartment_id,
                        'user_id' => $booking->user_id,
                        'date' => Carbon::parse($booking->check_in)->addDays($i)->format('Y-m-d'),
                        'created_at' => Carbon::now()->toDateTimeString(),
                        'updated_at' => Carbon::now()->toDateTimeString()
                    ]
                ]);
            }

        }
    }
}
