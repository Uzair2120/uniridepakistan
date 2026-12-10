<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Ride;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RideSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_search_shows_todays_rides_for_users_university(): void
    {
        $this->travelTo(now()->setTime(10, 0, 0));

        $city = City::factory()->create();
        $uniA = University::factory()->for($city)->create();
        $uniB = University::factory()->for($city)->create();

        $viewer = User::factory()->male()->create(['university_id' => $uniA->id]);
        $driverA = User::factory()->male()->create(['university_id' => $uniA->id]);
        $driverB = User::factory()->male()->create(['university_id' => $uniB->id]);

        Ride::factory()->for($driverA, 'driver')->create([
            'university_id' => $uniA->id,
            'from_location' => 'Today Uni A',
            'ride_date' => now()->toDateString(),
            'ride_time' => '15:00:00',
        ]);

        Ride::factory()->for($driverB, 'driver')->create([
            'university_id' => $uniB->id,
            'from_location' => 'Today Uni B',
            'ride_date' => now()->toDateString(),
            'ride_time' => '15:00:00',
        ]);

        Ride::factory()->for($driverA, 'driver')->create([
            'university_id' => $uniA->id,
            'from_location' => 'Tomorrow Uni A',
            'ride_date' => now()->addDay()->toDateString(),
            'ride_time' => '15:00:00',
        ]);

        $response = $this->actingAs($viewer)->get('/rides');

        $response->assertOk()
            ->assertSee('Today Uni A')
            ->assertDontSee('Today Uni B')
            ->assertDontSee('Tomorrow Uni A');
    }

    public function test_filters_hide_full_past_and_own_rides(): void
    {
        $this->travelTo(now()->setTime(10, 0, 0));

        $city = City::factory()->create();
        $uni = University::factory()->for($city)->create();
        $viewer = User::factory()->female()->create(['university_id' => $uni->id]);
        $driver = User::factory()->female()->create(['university_id' => $uni->id]);

        Ride::factory()->for($driver, 'driver')->create([
            'university_id' => $uni->id,
            'from_location' => 'Matching Ride',
            'to_location' => 'Main Gate',
            'ride_type' => 'intercity',
            'ride_date' => now()->addDay()->toDateString(),
            'ride_time' => '14:00:00',
            'price_per_seat' => 400,
            'total_seats' => 3,
            'available_seats' => 3,
            'women_only' => true,
        ]);

        Ride::factory()->full()->for($driver, 'driver')->create([
            'university_id' => $uni->id,
            'from_location' => 'Full Ride',
            'ride_date' => now()->addDay()->toDateString(),
        ]);

        Ride::factory()->past()->for($driver, 'driver')->create([
            'university_id' => $uni->id,
            'from_location' => 'Past Ride',
        ]);

        Ride::factory()->for($viewer, 'driver')->create([
            'university_id' => $uni->id,
            'from_location' => 'Viewer Own Ride',
            'ride_date' => now()->addDay()->toDateString(),
        ]);

        $response = $this->actingAs($viewer)->get('/rides?filtered=1&ride_type=intercity&max_price=500&seats=2&women_only=1&from=Matching&to=Main');

        $response->assertOk()
            ->assertSee('Matching Ride')
            ->assertDontSee('Full Ride')
            ->assertDontSee('Past Ride')
            ->assertDontSee('Viewer Own Ride');
    }

    public function test_like_wildcards_percent_and_underscore_are_treated_literally(): void
    {
        $driver = User::factory()->create();
        $viewer = User::factory()->create(['university_id' => $driver->university_id]);

        Ride::factory()->for($driver, 'driver')->create([
            'university_id' => $driver->university_id,
            'from_location' => '100% Pure Campus',
            'ride_date' => now()->addDay()->toDateString(),
        ]);

        Ride::factory()->for($driver, 'driver')->create([
            'university_id' => $driver->university_id,
            'from_location' => '1000 Pure Campus',
            'ride_date' => now()->addDay()->toDateString(),
        ]);

        Ride::factory()->for($driver, 'driver')->create([
            'university_id' => $driver->university_id,
            'from_location' => 'Gate_A Stop',
            'ride_date' => now()->addDay()->toDateString(),
        ]);

        Ride::factory()->for($driver, 'driver')->create([
            'university_id' => $driver->university_id,
            'from_location' => 'GateXA Stop',
            'ride_date' => now()->addDay()->toDateString(),
        ]);

        $this->actingAs($viewer)->get('/rides?filtered=1&from='.urlencode('100%'))
            ->assertOk()
            ->assertSee('100% Pure Campus')
            ->assertDontSee('1000 Pure Campus');

        $this->actingAs($viewer)->get('/rides?filtered=1&from='.urlencode('Gate_A'))
            ->assertOk()
            ->assertSee('Gate_A Stop')
            ->assertDontSee('GateXA Stop');
    }

    public function test_pagination_preserves_query_filters(): void
    {
        $driver = User::factory()->create();
        $viewer = User::factory()->create(['university_id' => $driver->university_id]);

        for ($i = 1; $i <= 12; $i++) {
            Ride::factory()->for($driver, 'driver')->create([
                'university_id' => $driver->university_id,
                'from_location' => "Gulberg Stop {$i}",
                'ride_date' => now()->addDay()->toDateString(),
                'ride_time' => sprintf('%02d:00:00', 8 + ($i % 10)),
            ]);
        }

        $response = $this->actingAs($viewer)->get('/rides?filtered=1&from=Gulberg');
        $response->assertOk();
        $response->assertSee('page=2');
        $response->assertSee('from=Gulberg');
    }
}
