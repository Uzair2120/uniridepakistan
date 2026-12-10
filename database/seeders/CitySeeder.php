<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Seed Pakistani cities across provinces and territories.
     */
    public function run(): void
    {
        $cities = [
            ['name' => 'Karachi', 'province' => 'Sindh'],
            ['name' => 'Hyderabad', 'province' => 'Sindh'],
            ['name' => 'Jamshoro', 'province' => 'Sindh'],
            ['name' => 'Sukkur', 'province' => 'Sindh'],
            ['name' => 'Nawabshah', 'province' => 'Sindh'],
            ['name' => 'Lahore', 'province' => 'Punjab'],
            ['name' => 'Rawalpindi', 'province' => 'Punjab'],
            ['name' => 'Faisalabad', 'province' => 'Punjab'],
            ['name' => 'Multan', 'province' => 'Punjab'],
            ['name' => 'Bahawalpur', 'province' => 'Punjab'],
            ['name' => 'Sargodha', 'province' => 'Punjab'],
            ['name' => 'Gujrat', 'province' => 'Punjab'],
            ['name' => 'Sialkot', 'province' => 'Punjab'],
            ['name' => 'Islamabad', 'province' => 'Islamabad Capital Territory'],
            ['name' => 'Peshawar', 'province' => 'Khyber Pakhtunkhwa'],
            ['name' => 'Abbottabad', 'province' => 'Khyber Pakhtunkhwa'],
            ['name' => 'Mardan', 'province' => 'Khyber Pakhtunkhwa'],
            ['name' => 'Dera Ismail Khan', 'province' => 'Khyber Pakhtunkhwa'],
            ['name' => 'Swat', 'province' => 'Khyber Pakhtunkhwa'],
            ['name' => 'Quetta', 'province' => 'Balochistan'],
            ['name' => 'Muzaffarabad', 'province' => 'Azad Jammu and Kashmir'],
            ['name' => 'Gilgit', 'province' => 'Gilgit-Baltistan'],
        ];

        foreach ($cities as $city) {
            City::query()->updateOrCreate(
                ['name' => $city['name']],
                ['province' => $city['province']]
            );
        }
    }
}
