<?php

namespace Database\Seeders;

use App\Models\Apartment;
use App\Models\User;
use App\Utils\Utils;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Ramsey\Uuid\Uuid;

class ApartmentBookingSeeder extends Seeder
{
    protected string $table = 'apartment_bookings';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $fake = Faker::create();
        for($i = 1; $i <= 5; $i++) {
            $apartment = Apartment::find($i);
            $duration = $fake->numberBetween(1,4);
            $guest = $fake->numberBetween(1,10);
            $amount = $apartment->price * $duration;
            $service = ($amount * 50)/100;
            $total = ($amount + $service);
            $check_in = Carbon::now();
            DB::table($this->table)->insert([
                [
                    'apartment_id' => $i,
                    'user_id' => User::find($fake->numberBetween(1,10))->id,
                    'check_in' => $check_in->toDateString(),
                    'check_out' => $check_in->addDays($duration)->toDateString(),
                    'no_of_guest' => $guest,
                    'apartment_amount' => $apartment->price,
                    'amount' => $amount,
                    'service_charge_fee' => $service,
                    'total_price' => $total,
                    'duration' => $duration,
                    'created_at' => Carbon::now()->toDateTimeString(),
                    'updated_at' => Carbon::now()->toDateTimeString()
                ]
            ]);
        }
    }
}
