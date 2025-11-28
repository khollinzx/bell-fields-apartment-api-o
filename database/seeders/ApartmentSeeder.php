<?php

namespace Database\Seeders;

use App\Utils\Utils;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Ramsey\Uuid\Uuid;

class ApartmentSeeder extends Seeder
{
    protected string $table = 'apartments';

    /**
     * Run the database seeds.
     *
     * @return void
     * Names of Apartments and prices.
     * 1 Room     Lily - 60k - Free wifi - no Living room & kitchen
     * 1 Bedroom  Daisy - 115k - Free wifi - Living room & Kitchen
     * 2 Bedroom  Holly - 125k - Free wifi - Living room & Kitchen
     * 3 Bedroom  Tulip -150k - Free wifi - Living room & Kitchen
     * 4 Bedroom   Rose - 200k - Free wifi - Living room & Kitchen
     */
    public function run()
    {

        $fake = Faker::create();
        DB::table($this->table)->insert([
            [
                'uuid' => Uuid::uuid4(),
                'name' =>  "Lily Apartment",
                'description' => "An apartment created with luxury.",
                'address' => "Ikeja GRA, Lagos",
                'guest_capacity' => 10,
                'price' => 60000,
                'caution_fee' => 35000,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'uuid' => Uuid::uuid4(),
                'name' =>  "Daisy Apartment",
                'description' => "An apartment created with luxury.",
                'address' => "Ikeja GRA, Lagos",
                'guest_capacity' => 10,
                'price' => 115000,
                'caution_fee' => 50000,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'uuid' => Uuid::uuid4(),
                'name' =>  "Holly Apartment",
                'description' => "An apartment created with luxury.",
                'address' => "Ikeja GRA, Lagos",
                'guest_capacity' => 10,
                'price' => 125000,
                'caution_fee' => 70000,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'uuid' => Uuid::uuid4(),
                'name' =>  "Tulip Apartment",
                'description' => "An apartment created with luxury.",
                'address' => "Ikeja GRA, Lagos",
                'guest_capacity' => 10,
                'price' => 150000,
                'caution_fee' => 100000,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'uuid' => Uuid::uuid4(),
                'name' =>  "Rose Apartment",
                'description' => "An apartment created with luxury.",
                'address' => "Ikeja GRA, Lagos",
                'guest_capacity' => 10,
                'price' => 200000,
                'caution_fee' => 100000,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ]
        ]);
    }
}
