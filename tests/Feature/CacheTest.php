<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Ride;
use App\Models\University;
use App\Models\User;
use App\Services\DirectoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_directory_cache_is_cleared_on_city_and_university_changes(): void
    {
        $city = City::factory()->create(['name' => 'Lahore']);
        $uni = University::factory()->for($city)->create(['name' => 'First Uni']);

        $directory = app(DirectoryService::class);
        $this->assertCount(1, $directory->citiesWithUniversities());
        $this->assertCount(1, $directory->universitiesForCity($city->id));
        $this->assertTrue(Cache::has(DirectoryService::CITIES_CACHE_KEY));
        $this->assertTrue(Cache::has(DirectoryService::universitiesCacheKey($city->id)));

        University::factory()->for($city)->create(['name' => 'Second Uni']);

        $this->assertFalse(Cache::has(DirectoryService::CITIES_CACHE_KEY));
        $this->assertFalse(Cache::has(DirectoryService::universitiesCacheKey($city->id)));
        $this->assertCount(2, $directory->universitiesForCity($city->id));

        $uni->delete();
        $this->assertCount(1, $directory->universitiesForCity($city->id));
    }

    public function test_search_results_refresh_after_ride_or_booking_changes(): void
    {
        $this->travelTo(now()->setTime(9, 0, 0));

        $uni = University::factory()->create();
        $driver = User::factory()->male()->create(['university_id' => $uni->id]);
        $viewer = User::factory()->male()->create(['university_id' => $uni->id]);

        $this->actingAs($viewer)->get('/rides')
            ->assertOk()
            ->assertDontSee('Newly Added Route');

        $ride = Ride::factory()->for($driver, 'driver')->create([
            'university_id' => $uni->id,
            'from_location' => 'Newly Added Route',
            'ride_date' => now()->toDateString(),
            'ride_time' => '15:00:00',
            'total_seats' => 1,
            'available_seats' => 1,
        ]);

        $this->actingAs($viewer)->get('/rides')
            ->assertOk()
            ->assertSee('Newly Added Route');

        $passenger = User::factory()->male()->create(['university_id' => $uni->id]);
        $this->actingAs($passenger)->post("/rides/{$ride->id}/bookings", ['seats' => 1]);
        $booking = $ride->bookings()->firstOrFail();
        $this->actingAs($driver)->post("/bookings/{$booking->id}/accept");

        $this->actingAs($viewer)->get('/rides')
            ->assertOk()
            ->assertDontSee('Newly Added Route');
    }

    public function test_women_only_rides_do_not_leak_to_male_users_through_cache(): void
    {
        $this->travelTo(now()->setTime(9, 0, 0));

        $uni = University::factory()->create();
        $femaleDriver = User::factory()->female()->create(['university_id' => $uni->id]);
        $femaleViewer = User::factory()->female()->create(['university_id' => $uni->id]);
        $maleViewer = User::factory()->male()->create(['university_id' => $uni->id]);

        Ride::factory()->womenOnly()->for($femaleDriver, 'driver')->create([
            'university_id' => $uni->id,
            'from_location' => 'Secret Women Route',
            'ride_date' => now()->toDateString(),
            'ride_time' => '16:00:00',
        ]);

        $this->actingAs($femaleViewer)->get('/rides')
            ->assertOk()
            ->assertSee('Secret Women Route');

        $this->actingAs($maleViewer)->get('/rides')
            ->assertOk()
            ->assertDontSee('Secret Women Route');
    }
}
