<?php

namespace Database\Seeders;

use App\Models\Comic;
use App\Models\ComicCatalog;
use App\Utils\Utils;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravolt\Avatar\Avatar;

class UserBookingDetailSeeder extends Seeder
{
    protected string $table = 'user_booking_details';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $fake = Faker::create();
        for($i = 1; $i <= 10; $i++) {
            for($j = 1; $j <= 5; $j++) {
                DB::table($this->table)->insert([
                    [
                        'user_id' => $i,
                        'address' => $fake->address,
                        "phone" => $fake->phoneNumber,
                        'created_at' => Carbon::now()->toDateTimeString(),
                        'updated_at' => Carbon::now()->toDateTimeString()
                    ]
                ]);
            }
        }
    }
}
