<?php

namespace Database\Seeders;

use App\Utils\Utils;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Ramsey\Uuid\Uuid;

class AdminSeeder extends Seeder
{
    protected string $table = 'admins';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table($this->table)->insert([
            [
                'first_name' =>  "Collins",
                'last_name' => "Benson",
                'phone' => "08188531726",
                'email' => 'admin@bellfieldsapartments.com',
                'password' => Hash::make('password'),
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'first_name' =>  "Motunrayo",
                'last_name' => "Odunisi",
                'phone' => "08188531726",
                'email' => 'superadmin@bellfieldsapartments.com',
                'password' => Hash::make('password'),
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ]
        ]);
    }
}
