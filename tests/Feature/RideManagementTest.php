<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\RideStatus;
use App\Models\Booking;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RideManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_create_valid_ride(): void
    {
        $driver = User::factory()->create();
        $departure = now()->addHours(3);

        $response = $this->actingAs($driver)->post('/rides', [
            'from_location' => 'Gulberg III',
            'to_location' => 'LUMS Main Gate',
            'ride_type' => 'local',
            'ride_date' => $departure->format('Y-m-d'),
            'ride_time' => $departure->format('H:i'),
            'total_seats' => 3,
            'price_per_seat' => 250,
            'notes' => 'Meet near Liberty',
        ]);

        $ride = Ride::query()->firstOrFail();
        $response->assertRedirect(route('rides.show', $ride));
        $this->assertSame($driver->id, $ride->driver_id);
        $this->assertSame($driver->university_id, $ride->university_id);
        $this->assertSame(3, $ride->available_seats);
        $this->assertSame(RideStatus::Open, $ride->status);
    }

    public function test_past_date_or_too_soon_departure_is_rejected(): void
    {
        $driver = User::factory()->create();
        $past = now()->subHour();

        $this->actingAs($driver)->post('/rides', [
            'from_location' => 'A',
            'to_location' => 'B',
            'ride_type' => 'local',
            'ride_date' => $past->format('Y-m-d'),
            'ride_time' => $past->format('H:i'),
            'total_seats' => 2,
            'price_per_seat' => 100,
        ])->assertSessionHasErrors('ride_time');
    }

    public function test_same_from_and_to_case_insensitive_is_rejected(): void
    {
        $driver = User::factory()->create();
        $departure = now()->addHours(2);

        $this->actingAs($driver)->post('/rides', [
            'from_location' => 'Main Gate',
            'to_location' => 'main gate',
            'ride_type' => 'local',
            'ride_date' => $departure->format('Y-m-d'),
            'ride_time' => $departure->format('H:i'),
            'total_seats' => 2,
            'price_per_seat' => 100,
        ])->assertSessionHasErrors('to_location');
    }

    public function test_women_only_ride_requires_female_driver(): void
    {
        $maleDriver = User::factory()->male()->create();
        $departure = now()->addHours(2);

        $this->actingAs($maleDriver)->post('/rides', [
            'from_location' => 'DHA',
            'to_location' => 'Campus',
            'ride_type' => 'local',
            'ride_date' => $departure->format('Y-m-d'),
            'ride_time' => $departure->format('H:i'),
            'total_seats' => 2,
            'price_per_seat' => 100,
            'women_only' => '1',
        ])->assertSessionHasErrors('women_only');
    }

    public function test_repeat_creates_matching_dates_including_weekends_with_one_series_id(): void
    {
        $driver = User::factory()->create();
        // Choose a fixed future Monday
        $monday = now()->next('Monday');

        $this->actingAs($driver)->post('/rides', [
            'from_location' => 'Model Town',
            'to_location' => 'Campus',
            'ride_type' => 'local',
            'ride_date' => $monday->format('Y-m-d'),
            'ride_time' => '09:00',
            'total_seats' => 3,
            'price_per_seat' => 200,
            'is_repeat' => '1',
            'repeat_days' => ['mon', 'sat', 'sun'],
            'repeat_weeks' => 2,
        ])->assertRedirect();

        // 2 weeks * 3 matching days/week = 6 rides (Mon, Sat, Sun x 2)
        $rides = Ride::query()->orderBy('ride_date')->get();
        $this->assertCount(6, $rides);
        $this->assertNotNull($rides->first()->series_id);
        $this->assertCount(1, $rides->pluck('series_id')->unique());
    }

    public function test_edit_is_limited_when_a_booking_is_accepted(): void
    {
        $driver = User::factory()->create();
        $ride = Ride::factory()->for($driver, 'driver')->create([
            'from_location' => 'Original Start',
            'price_per_seat' => 200,
            'notes' => 'Old note',
        ]);
        Booking::factory()->accepted()->for($ride)->create();

        // Trying to alter locked field fails validation
        $this->actingAs($driver)->put("/rides/{$ride->id}", [
            'from_location' => 'Changed Start',
            'price_per_seat' => 300,
            'notes' => 'New note',
        ])->assertSessionHasErrors('from_location');

        // Updating only price and notes succeeds
        $this->actingAs($driver)->put("/rides/{$ride->id}", [
            'price_per_seat' => 350,
            'notes' => 'Updated note',
        ])->assertRedirect(route('rides.show', $ride));

        $ride->refresh();
        $this->assertSame('Original Start', $ride->from_location);
        $this->assertSame(350, $ride->price_per_seat);
        $this->assertSame('Updated note', $ride->notes);
    }

    public function test_cancelling_ride_also_cancels_pending_and_accepted_bookings(): void
    {
        $driver = User::factory()->create();
        $ride = Ride::factory()->for($driver, 'driver')->create();
        $pending = Booking::factory()->for($ride)->create();
        $accepted = Booking::factory()->accepted()->for($ride)->create();

        $this->actingAs($driver)->post("/rides/{$ride->id}/cancel")
            ->assertRedirect(route('rides.mine'));

        $this->assertSame(RideStatus::Cancelled, $ride->fresh()->status);
        $this->assertSame(BookingStatus::Cancelled, $pending->fresh()->status);
        $this->assertSame(BookingStatus::Cancelled, $accepted->fresh()->status);
    }

    public function test_complete_only_allowed_after_ride_time_and_cancels_pending_bookings(): void
    {
        $driver = User::factory()->create();
        $futureRide = Ride::factory()->for($driver, 'driver')->create();

        $this->actingAs($driver)->post("/rides/{$futureRide->id}/complete")
            ->assertSessionHas('error');
        $this->assertSame(RideStatus::Open, $futureRide->fresh()->status);

        $pastRide = Ride::factory()->past()->for($driver, 'driver')->create();
        $pending = Booking::factory()->for($pastRide)->create();
        $accepted = Booking::factory()->accepted()->for($pastRide)->create();

        $this->actingAs($driver)->post("/rides/{$pastRide->id}/complete")
            ->assertRedirect(route('rides.show', $pastRide));

        $this->assertSame(RideStatus::Completed, $pastRide->fresh()->status);
        $this->assertSame(BookingStatus::Cancelled, $pending->fresh()->status);
        $this->assertSame(BookingStatus::Accepted, $accepted->fresh()->status);
    }

    public function test_my_rides_groups_monthly_series_into_one_entry_and_supports_series_actions(): void
    {
        $driver = User::factory()->create();
        $monday = now()->next('Monday');

        $this->actingAs($driver)->post('/rides', [
            'from_location' => 'DHA Phase 4',
            'to_location' => 'LUMS Main Gate',
            'ride_type' => 'local',
            'ride_date' => $monday->format('Y-m-d'),
            'ride_time' => '08:30',
            'total_seats' => 3,
            'price_per_seat' => 250,
            'is_repeat' => '1',
            'repeat_days' => ['mon', 'wed', 'fri'],
            'repeat_weeks' => 4,
        ])->assertRedirect();

        $rides = Ride::query()->where('driver_id', $driver->id)->orderBy('ride_date')->get();
        $this->assertCount(12, $rides);

        // My Rides groups all 12 days into ONE ride card
        $response = $this->actingAs($driver)->get('/my-rides');
        $response->assertOk()
            ->assertSee('Multi-day')
            ->assertSee('12 days');

        $first = $rides->first();

        // Update entire series at once
        $this->actingAs($driver)->put("/rides/{$first->id}", [
            'from_location' => 'DHA Phase 5',
            'to_location' => 'LUMS Main Gate',
            'ride_type' => 'local',
            'ride_date' => $first->ride_date->format('Y-m-d'),
            'ride_time' => '09:00',
            'total_seats' => 4,
            'price_per_seat' => 300,
            'apply_to_series' => '1',
        ])->assertRedirect(route('rides.show', $first));

        $this->assertSame(12, Ride::query()->where('series_id', $first->series_id)->where('price_per_seat', 300)->count());

        // Add an extra day to the same ride series
        $extraDate = $rides->last()->ride_date->copy()->addDays(2)->format('Y-m-d');
        $this->actingAs($driver)->post("/rides/{$first->id}/days", [
            'new_ride_date' => $extraDate,
        ])->assertRedirect(route('rides.edit', $first));

        $this->assertSame(13, Ride::query()->where('series_id', $first->series_id)->count());

        // Cancel entire series
        $this->actingAs($driver)->post("/rides/{$first->id}/cancel-series")
            ->assertRedirect(route('rides.mine'));

        $this->assertSame(13, Ride::query()->where('series_id', $first->series_id)->where('status', RideStatus::Cancelled)->count());
    }

    public function test_driver_can_bulk_cancel_own_selected_rides_only(): void
    {
        $driver = User::factory()->create();
        $otherDriver = User::factory()->create();

        $ride1 = Ride::factory()->for($driver, 'driver')->create();
        $ride2 = Ride::factory()->for($driver, 'driver')->create();
        $ride3 = Ride::factory()->for($driver, 'driver')->create();
        $otherRide = Ride::factory()->for($otherDriver, 'driver')->create();

        $booking = Booking::factory()->accepted()->for($ride1)->create();

        $this->actingAs($driver)->post('/rides/bulk-cancel', [
            'ride_ids' => [$ride1->id, $ride2->id, $otherRide->id],
        ])->assertRedirect(route('rides.mine'));

        $this->assertSame(RideStatus::Cancelled, $ride1->fresh()->status);
        $this->assertSame(RideStatus::Cancelled, $ride2->fresh()->status);
        $this->assertSame(BookingStatus::Cancelled, $booking->fresh()->status);
        $this->assertSame(RideStatus::Open, $ride3->fresh()->status);
        $this->assertSame(RideStatus::Open, $otherRide->fresh()->status);
    }
}
