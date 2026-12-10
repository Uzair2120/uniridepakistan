<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\RideStatus;
use App\Models\Booking;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_passenger_can_request_seat_and_reuse_cancelled_booking(): void
    {
        $driver = User::factory()->create();
        $passenger = User::factory()->create();
        $ride = Ride::factory()->for($driver, 'driver')->create(['total_seats' => 3, 'available_seats' => 3]);

        $this->actingAs($passenger)->post("/rides/{$ride->id}/bookings", ['seats' => 2])
            ->assertRedirect(route('rides.show', $ride));

        $booking = Booking::query()->where('ride_id', $ride->id)->where('passenger_id', $passenger->id)->firstOrFail();
        $this->assertSame(BookingStatus::Pending, $booking->status);
        $this->assertSame(2, $booking->seats);

        $this->actingAs($passenger)->post("/bookings/{$booking->id}/cancel");
        $this->assertSame(BookingStatus::Cancelled, $booking->fresh()->status);

        $this->actingAs($passenger)->post("/rides/{$ride->id}/bookings", ['seats' => 1])
            ->assertRedirect(route('rides.show', $ride));

        $this->assertSame(1, Booking::query()->where('ride_id', $ride->id)->count());
        $this->assertSame(BookingStatus::Pending, $booking->fresh()->status);
        $this->assertSame(1, $booking->fresh()->seats);
    }

    public function test_own_ride_duplicate_rejected_full_and_past_ride_bookings_are_blocked(): void
    {
        $driver = User::factory()->create();
        $passenger = User::factory()->create();

        $openRide = Ride::factory()->for($driver, 'driver')->create();
        $fullRide = Ride::factory()->full()->for($driver, 'driver')->create();
        $pastRide = Ride::factory()->past()->for($driver, 'driver')->create();

        $this->actingAs($driver)->post("/rides/{$openRide->id}/bookings", ['seats' => 1])->assertForbidden();
        $this->actingAs($passenger)->post("/rides/{$fullRide->id}/bookings", ['seats' => 1])->assertSessionHas('error');
        $this->actingAs($passenger)->post("/rides/{$pastRide->id}/bookings", ['seats' => 1])->assertSessionHas('error');

        Booking::factory()->for($openRide)->for($passenger, 'passenger')->create();
        $this->actingAs($passenger)->post("/rides/{$openRide->id}/bookings", ['seats' => 1])->assertSessionHas('error');

        $rejectedRide = Ride::factory()->for($driver, 'driver')->create();
        Booking::factory()->rejected()->for($rejectedRide)->for($passenger, 'passenger')->create();
        $this->actingAs($passenger)->post("/rides/{$rejectedRide->id}/bookings", ['seats' => 1])->assertSessionHas('error');
    }

    public function test_accept_decrements_seats_marks_full_and_cancel_reopens_ride(): void
    {
        $driver = User::factory()->create();
        $passenger = User::factory()->create();
        $ride = Ride::factory()->for($driver, 'driver')->create(['total_seats' => 2, 'available_seats' => 2]);
        $booking = Booking::factory()->for($ride)->for($passenger, 'passenger')->create(['seats' => 2]);

        $this->actingAs($driver)->post("/bookings/{$booking->id}/accept")
            ->assertRedirect();

        $ride->refresh();
        $this->assertSame(0, $ride->available_seats);
        $this->assertSame(RideStatus::Full, $ride->status);
        $this->assertSame(BookingStatus::Accepted, $booking->fresh()->status);

        $this->actingAs($passenger)->post("/bookings/{$booking->id}/cancel")
            ->assertRedirect();

        $ride->refresh();
        $this->assertSame(2, $ride->available_seats);
        $this->assertSame(RideStatus::Open, $ride->status);
        $this->assertSame(BookingStatus::Cancelled, $booking->fresh()->status);
    }

    public function test_accepting_more_seats_than_remain_fails(): void
    {
        $driver = User::factory()->create();
        $passengerA = User::factory()->create();
        $passengerB = User::factory()->create();
        $ride = Ride::factory()->for($driver, 'driver')->create(['total_seats' => 2, 'available_seats' => 2]);

        $bookingA = Booking::factory()->for($ride)->for($passengerA, 'passenger')->create(['seats' => 2]);
        $bookingB = Booking::factory()->for($ride)->for($passengerB, 'passenger')->create(['seats' => 1]);

        $this->actingAs($driver)->post("/bookings/{$bookingA->id}/accept");
        $this->actingAs($driver)->post("/bookings/{$bookingB->id}/accept")
            ->assertSessionHas('error');

        $this->assertSame(BookingStatus::Pending, $bookingB->fresh()->status);
    }

    public function test_phone_numbers_are_visible_only_after_acceptance(): void
    {
        $driver = User::factory()->create(['phone' => '+923001112233']);
        $passenger = User::factory()->create(['phone' => '+923009998877']);
        $ride = Ride::factory()->for($driver, 'driver')->create(['total_seats' => 2, 'available_seats' => 2]);
        $booking = Booking::factory()->for($ride)->for($passenger, 'passenger')->create(['seats' => 1]);

        $this->actingAs($passenger)->get("/rides/{$ride->id}")
            ->assertOk()
            ->assertDontSee('+923001112233');

        $this->actingAs($driver)->get("/rides/{$ride->id}")
            ->assertOk()
            ->assertDontSee('+923009998877');

        $this->actingAs($driver)->post("/bookings/{$booking->id}/accept");

        $this->actingAs($passenger)->get("/rides/{$ride->id}")
            ->assertOk()
            ->assertSee('+923001112233');

        $this->actingAs($driver)->get("/rides/{$ride->id}")
            ->assertOk()
            ->assertSee('+923009998877');
    }
}
