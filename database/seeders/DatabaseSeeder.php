<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            UserSeeder::class,
            UserBookingDetailSeeder::class,
            ApartmentSeeder::class,
            ApartmentSpecificationSeeder::class,
            ApartmentVideoSeeder::class,
            ApartmentImageSeeder::class,
            ApartmentBookingSeeder::class,
            ApartmentBookingBreakdownSeeder::class,
        ]);
    }
}
