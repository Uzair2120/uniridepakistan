<?php

namespace Database\Factories;

use App\Enums\Gender;
use App\Enums\UserRole;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->userName().'@student.edu.pk',
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('Password123'),
            'phone' => '+923'.fake()->numerify('#########'),
            'gender' => fake()->randomElement([Gender::Male, Gender::Female]),
            'student_id' => strtoupper(fake()->unique()->bothify('FA##-BCS-###')),
            'university_id' => University::factory(),
            'role' => UserRole::Student,
            'is_blocked' => false,
            'vehicle_details' => null,
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'phone' => null,
            'gender' => null,
            'student_id' => null,
            'university_id' => null,
            'role' => UserRole::Admin,
        ]);
    }

    public function female(): static
    {
        return $this->state(fn (array $attributes): array => [
            'gender' => Gender::Female,
        ]);
    }

    public function male(): static
    {
        return $this->state(fn (array $attributes): array => [
            'gender' => Gender::Male,
        ]);
    }

    public function blocked(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_blocked' => true,
        ]);
    }
}
