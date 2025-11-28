<?php

namespace Database\Seeders;

use App\Utils\Utils;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Ramsey\Uuid\Uuid;

class UserSeeder extends Seeder
{
    protected string $table = 'users';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $fake = Faker::create();
        for($i = 1; $i <= 10; $i++) {
            DB::table($this->table)->insert([
                [
                    'first_name' => $fake->firstName,
                    'last_name' => $fake->lastName,
                    'email' => $fake->email,
                    'phone' => $fake->phoneNumber,
                    'password' => Hash::make('password'),
                    'created_at' => Carbon::now()->toDateTimeString(),
                    'updated_at' => Carbon::now()->toDateTimeString()
                ]
            ]);
        }
    }
}
