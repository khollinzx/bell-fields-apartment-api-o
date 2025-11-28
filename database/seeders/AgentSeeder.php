<?php

namespace Database\Seeders;

use App\Utils\Utils;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Ramsey\Uuid\Uuid;

class AgentSeeder extends Seeder
{
    protected string $table = 'agents';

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
                'uuid' => Uuid::uuid4(),
                'first_name' =>  "Tobiloba",
                'last_name' =>  "Balogun",
                'email' => "An apartment created with luxury.",
                'password' => "Ikeja GRA, Lagos",
                'phone' => 10,
                'address' => 60000,
                'referral_code' => Utils::generateQR(),
                'bvn' => 54362541382,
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
