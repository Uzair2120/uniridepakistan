<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Message;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RideChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_participants_have_isolated_private_chats_per_passenger_and_escaped_messages(): void
    {
        $driver = User::factory()->create();
        $passengerA = User::factory()->create();
        $passengerB = User::factory()->create();
        $ride = Ride::factory()->for($driver, 'driver')->create();
        $bookingA = Booking::factory()->accepted()->for($ride)->for($passengerA, 'passenger')->create();
        $bookingB = Booking::factory()->accepted()->for($ride)->for($passengerB, 'passenger')->create();

        $this->actingAs($passengerA)->post("/rides/{$ride->id}/chat", [
            'body' => '<script>alert(1)</script> Private for A',
            'booking_id' => $bookingA->id,
        ])->assertRedirect(route('rides.chat', ['ride' => $ride, 'booking' => $bookingA->id]));

        $this->actingAs($passengerB)->post("/rides/{$ride->id}/chat", [
            'body' => 'Private for B',
            'booking_id' => $bookingB->id,
        ])->assertRedirect(route('rides.chat', ['ride' => $ride, 'booking' => $bookingB->id]));

        // Driver sees each passenger's private thread separately
        $this->actingAs($driver)->get("/rides/{$ride->id}/chat?booking={$bookingA->id}")
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt; Private for A', false)
            ->assertDontSee('Private for B');

        $this->actingAs($driver)->get("/rides/{$ride->id}/chat?booking={$bookingB->id}")
            ->assertOk()
            ->assertSee('Private for B')
            ->assertDontSee('Private for A');

        // Passenger A cannot read Passenger B's thread
        $this->actingAs($passengerA)->get("/rides/{$ride->id}/chat?booking={$bookingB->id}")
            ->assertForbidden();
        $this->actingAs($passengerA)->getJson("/rides/{$ride->id}/chat/messages?booking={$bookingB->id}")
            ->assertForbidden();
    }

    public function test_empty_and_over_1000_char_messages_are_rejected(): void
    {
        $driver = User::factory()->create();
        $passenger = User::factory()->create();
        $ride = Ride::factory()->for($driver, 'driver')->create();
        $booking = Booking::factory()->accepted()->for($ride)->for($passenger, 'passenger')->create();

        $this->actingAs($driver)->post("/rides/{$ride->id}/chat", [
            'body' => '   ',
            'booking_id' => $booking->id,
        ])->assertSessionHasErrors('body');

        $this->actingAs($driver)->post("/rides/{$ride->id}/chat", [
            'body' => str_repeat('a', 1001),
            'booking_id' => $booking->id,
        ])->assertSessionHasErrors('body');
    }

    public function test_polling_with_after_returns_only_newer_messages_for_that_booking(): void
    {
        $driver = User::factory()->create();
        $passenger = User::factory()->create();
        $ride = Ride::factory()->for($driver, 'driver')->create();
        $booking = Booking::factory()->accepted()->for($ride)->for($passenger, 'passenger')->create();

        $first = Message::factory()->for($ride)->for($driver, 'sender')->create([
            'booking_id' => $booking->id,
            'body' => 'First message',
        ]);
        $second = Message::factory()->for($ride)->for($driver, 'sender')->create([
            'booking_id' => $booking->id,
            'body' => 'Second message',
        ]);

        $response = $this->actingAs($driver)->getJson("/rides/{$ride->id}/chat/messages?booking={$booking->id}&after={$first->id}");

        $response->assertOk()
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.id', $second->id)
            ->assertJsonPath('messages.0.body', 'Second message')
            ->assertJsonPath('closed', false);
    }

    public function test_cancelled_and_stale_completed_ride_chats_are_closed_for_sending(): void
    {
        $driver = User::factory()->create();
        $passenger = User::factory()->create();
        $cancelledRide = Ride::factory()->cancelled()->for($driver, 'driver')->create();
        $cancelledBooking = Booking::factory()->accepted()->for($cancelledRide)->for($passenger, 'passenger')->create();

        $staleCompletedRide = Ride::factory()->completed()->for($driver, 'driver')->create([
            'updated_at' => now()->subHours(49),
        ]);
        $completedBooking = Booking::factory()->accepted()->for($staleCompletedRide)->for($passenger, 'passenger')->create();

        $this->actingAs($driver)->get("/rides/{$cancelledRide->id}/chat?booking={$cancelledBooking->id}")->assertOk();
        $this->actingAs($driver)->postJson("/rides/{$cancelledRide->id}/chat", [
            'body' => 'Hello',
            'booking_id' => $cancelledBooking->id,
        ])->assertStatus(422);

        $this->actingAs($driver)->postJson("/rides/{$staleCompletedRide->id}/chat", [
            'body' => 'Hello',
            'booking_id' => $completedBooking->id,
        ])->assertStatus(422);
    }

    public function test_chat_sending_is_throttled_after_20_messages_per_minute(): void
    {
        $driver = User::factory()->create();
        $passenger = User::factory()->create();
        $ride = Ride::factory()->for($driver, 'driver')->create();
        $booking = Booking::factory()->accepted()->for($ride)->for($passenger, 'passenger')->create();

        for ($i = 1; $i <= 20; $i++) {
            $this->actingAs($driver)->postJson("/rides/{$ride->id}/chat", [
                'body' => "Message {$i}",
                'booking_id' => $booking->id,
            ])->assertCreated();
        }

        $this->actingAs($driver)->postJson("/rides/{$ride->id}/chat", [
            'body' => 'Message 21',
            'booking_id' => $booking->id,
        ])->assertStatus(429);
    }
}
