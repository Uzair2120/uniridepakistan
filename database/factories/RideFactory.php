<?php

namespace Database\Factories;

use App\Enums\RideStatus;
use App\Enums\RideType;
use App\Models\Ride;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ride>
 */
class RideFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $departure = now()->addHours(3);
        $seats = fake()->numberBetween(2, 4);

        return [
            'driver_id' => User::factory(),
            'university_id' => University::factory(),
            'series_id' => null,
            'from_location' => fake()->streetName(),
            'to_location' => 'Main Campus Gate',
            'ride_type' => RideType::Local,
            'ride_date' => $departure->format('Y-m-d'),
            'ride_time' => $departure->format('H:i:s'),
            'total_seats' => $seats,
            'available_seats' => $seats,
            'price_per_seat' => fake()->numberBetween(150, 500),
            'women_only' => false,
            'notes' => null,
            'status' => RideStatus::Open,
        ];
    }

    public function womenOnly(): static
    {
        return $this->state(fn (array $attributes): array => [
            'driver_id' => User::factory()->female(),
            'women_only' => true,
        ]);
    }

    public function intercity(): static
    {
        return $this->state(fn (array $attributes): array => [
            'ride_type' => RideType::Intercity,
            'price_per_seat' => fake()->numberBetween(1200, 3500),
        ]);
    }

    public function full(): static
    {
        return $this->state(fn (array $attributes): array => [
            'available_seats' => 0,
            'status' => RideStatus::Full,
        ]);
    }

    public function completed(): static
    {
        $past = now()->subHours(2);

        return $this->state(fn (array $attributes): array => [
            'ride_date' => $past->format('Y-m-d'),
            'ride_time' => $past->format('H:i:s'),
            'status' => RideStatus::Completed,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => RideStatus::Cancelled,
        ]);
    }

    public function past(): static
    {
        $past = now()->subHours(2);

        return $this->state(fn (array $attributes): array => [
            'ride_date' => $past->format('Y-m-d'),
            'ride_time' => $past->format('H:i:s'),
        ]);
    }
}
