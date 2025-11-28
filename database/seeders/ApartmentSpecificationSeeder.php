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

class ApartmentSpecificationSeeder extends Seeder
{
    protected string $table = 'apartment_specifications';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $fake = Faker::create();
            DB::table($this->table)->insert([
                [
                    'apartment_id' => 1,
                    'no_of_bedroom' => 1,
                    'no_of_bathroom' => 1,
                    'no_of_sqft' => 0,
                    'has_laundry' => 1,
                    'has_gym' => 0,
                    'has_air_conditioning' => 1,
                    'has_wifi' => 1,
                    'has_kitchen' => 0,
                    'has_parking_space' => 1,
                    'has_swimming_pool' => 0,
                    'has_lounge' => 0,
                    'has_security' => 1,
                    'created_at' => Carbon::now()->toDateTimeString(),
                    'updated_at' => Carbon::now()->toDateTimeString()
                ],
                [
                    'apartment_id' => 2,
                    'no_of_bedroom' => 1,
                    'no_of_bathroom' => 1,
                    'no_of_sqft' => 0,
                    'has_laundry' => 1,
                    'has_gym' => 0,
                    'has_air_conditioning' => 1,
                    'has_wifi' => 1,
                    'has_kitchen' => 1,
                    'has_parking_space' => 1,
                    'has_swimming_pool' => 0,
                    'has_lounge' => 1,
                    'has_security' => 1,
                    'created_at' => Carbon::now()->toDateTimeString(),
                    'updated_at' => Carbon::now()->toDateTimeString()
                ],
                [
                    'apartment_id' => 3,
                    'no_of_bedroom' => 2,
                    'no_of_bathroom' => 2,
                    'no_of_sqft' => 0,
                    'has_laundry' => 1,
                    'has_gym' => 0,
                    'has_air_conditioning' => 1,
                    'has_wifi' => 1,
                    'has_kitchen' => 1,
                    'has_parking_space' => 1,
                    'has_swimming_pool' => 0,
                    'has_lounge' => 1,
                    'has_security' => 1,
                    'created_at' => Carbon::now()->toDateTimeString(),
                    'updated_at' => Carbon::now()->toDateTimeString()
                ],
                [
                    'apartment_id' => 4,
                    'no_of_bedroom' => 3,
                    'no_of_bathroom' => 3,
                    'no_of_sqft' => 0,
                    'has_laundry' => 1,
                    'has_gym' => 0,
                    'has_air_conditioning' => 1,
                    'has_wifi' => 1,
                    'has_kitchen' => 1,
                    'has_parking_space' => 1,
                    'has_swimming_pool' => 0,
                    'has_lounge' => 1,
                    'has_security' => 1,
                    'created_at' => Carbon::now()->toDateTimeString(),
                    'updated_at' => Carbon::now()->toDateTimeString()
                ],
                [
                    'apartment_id' => 5,
                    'no_of_bedroom' => 4,
                    'no_of_bathroom' => 4,
                    'no_of_sqft' => 0,
                    'has_laundry' => 1,
                    'has_gym' => 0,
                    'has_air_conditioning' => 1,
                    'has_wifi' => 1,
                    'has_kitchen' => 1,
                    'has_parking_space' => 1,
                    'has_swimming_pool' => 0,
                    'has_lounge' => 1,
                    'has_security' => 1,
                    'created_at' => Carbon::now()->toDateTimeString(),
                    'updated_at' => Carbon::now()->toDateTimeString()
                ]
            ]);
    }
}
