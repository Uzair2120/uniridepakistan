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
            CitySeeder::class,
            UniversitySeeder::class,
            AdminSeeder::class,
        ]);

        if (app()->environment('local') && class_exists(DemoSeeder::class)) {
            $this->call(DemoSeeder::class);
        }
    }
}
