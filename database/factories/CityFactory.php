<?php

namespace Database\Factories;

use App\Models\City;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<City>
 */
class CityFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->city(),
            'province' => fake()->randomElement([
                'Sindh',
                'Punjab',
                'Islamabad Capital Territory',
                'Khyber Pakhtunkhwa',
                'Balochistan',
            ]),
        ];
    }
}
