<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\RideStatus;
use App\Models\City;
use App\Models\Report;
use App\Models\Ride;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class FullDemoFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_end_to_end_carpool_and_moderation_workflow(): void
    {
        $city = City::factory()->create(['name' => 'Lahore']);
        $university = University::factory()->for($city)->create(['name' => 'LUMS']);

        // 1. Register first student (driver) & verify email
        $this->post('/register', [
            'name' => 'Driver Student',
            'email' => 'driver.flow@lums.edu.pk',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'phone' => '03001234567',
            'gender' => 'male',
            'city_id' => $city->id,
            'university_id' => $university->id,
            'student_id' => 'LUMS-FLOW-1',
        ])->assertRedirect('/rides');

        $driver = User::query()->where('email', 'driver.flow@lums.edu.pk')->firstOrFail();
        $verifyUrl = URL::temporarySignedRoute('verification.verify', now()->addMinutes(30), [
            'id' => $driver->id,
            'hash' => sha1($driver->email),
        ]);
        $this->actingAs($driver)->get($verifyUrl)->assertRedirect('/rides?verified=1');
        $this->assertNotNull($driver->fresh()->email_verified_at);

        // 2. Driver offers a repeating ride
        $startDate = now()->addDay()->format('Y-m-d');
        $this->actingAs($driver)->get('/rides/create')->assertOk();
        $this->actingAs($driver)->post('/rides', [
            'from_location' => 'Model Town',
            'to_location' => 'LUMS Main Gate',
            'ride_type' => 'local',
            'ride_date' => $startDate,
            'ride_time' => '08:30',
            'total_seats' => 2,
            'price_per_seat' => 250,
            'is_repeat' => '1',
            'repeat_days' => ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'],
            'repeat_weeks' => 1,
        ])->assertRedirect();

        $rides = Ride::query()->where('driver_id', $driver->id)->orderBy('ride_date')->get();
        $this->assertCount(7, $rides);
        $ride = $rides->first();

        // 3. Second student searches, views, and requests a seat
        $passenger = User::factory()->male()->create(['university_id' => $university->id]);
        $this->actingAs($passenger)->get('/rides?filtered=1&date='.$startDate.'&university_id='.$university->id)
            ->assertOk()
            ->assertSee('Model Town');

        $this->actingAs($passenger)->post("/rides/{$ride->id}/bookings", ['seats' => 1])
            ->assertRedirect(route('rides.show', $ride));
        $booking = $ride->bookings()->firstOrFail();

        // 4. Driver accepts booking, checks My Rides & My Bookings
        $this->actingAs($driver)->get('/my-rides')->assertOk()->assertSee('Model Town');
        $this->actingAs($driver)->post("/bookings/{$booking->id}/accept")->assertRedirect();
        $this->assertSame(BookingStatus::Accepted, $booking->fresh()->status);
        $this->actingAs($passenger)->get('/my-bookings')->assertOk()->assertSee('Model Town');

        // 5. Both chat
        $this->actingAs($passenger)->get("/rides/{$ride->id}/chat")->assertOk();
        $this->actingAs($passenger)->post("/rides/{$ride->id}/chat", ['body' => 'On my way!'])->assertRedirect();
        $this->actingAs($driver)->post("/rides/{$ride->id}/chat", ['body' => 'Waiting at gate.'])->assertRedirect();
        $this->actingAs($passenger)->get("/rides/{$ride->id}/chat")->assertOk()->assertSee('Waiting at gate.');

        // 6. Travel past departure, driver completes ride, both rate each other
        $this->travelTo($ride->departureAt()->addMinutes(10));
        $this->actingAs($driver)->post("/rides/{$ride->id}/complete")->assertRedirect();
        $this->assertSame(RideStatus::Completed, $ride->fresh()->status);

        $this->actingAs($passenger)->post("/rides/{$ride->id}/reviews", [
            'reviewee_id' => $driver->id,
            'rating' => 5,
            'comment' => 'Great ride!',
        ])->assertSessionHas('success');

        $this->actingAs($driver)->post("/rides/{$ride->id}/reviews", [
            'reviewee_id' => $passenger->id,
            'rating' => 5,
            'comment' => 'Punctual passenger!',
        ])->assertSessionHas('success');

        // 7. Passenger views profile & reports driver; admin reviews and blocks driver
        $this->actingAs($passenger)->get("/users/{$driver->id}")->assertOk()->assertSee('Great ride!');
        $this->actingAs($passenger)->post("/users/{$driver->id}/reports", [
            'reason' => 'Reckless driving near campus roundabout.',
        ])->assertRedirect();

        $admin = User::factory()->admin()->create();
        $report = Report::query()->firstOrFail();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/cities')->assertOk();
        $this->actingAs($admin)->get('/admin/universities')->assertOk();
        $this->actingAs($admin)->get('/admin/rides')->assertOk();
        $this->actingAs($admin)->get('/admin/reports')->assertOk();
        $this->actingAs($driver)->get('/profile')->assertOk();

        $this->actingAs($admin)->post("/admin/reports/{$report->id}/resolve", [
            'block_user' => '1',
        ])->assertRedirect();

        $this->assertTrue($driver->fresh()->is_blocked);
        $this->actingAs($driver->fresh())->get('/rides')->assertRedirect('/login');
    }
}
