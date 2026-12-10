<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_rides(): void
    {
        $this->get('/rides')->assertRedirect('/login');
        $this->get('/rides/create')->assertRedirect('/login');
        $this->get('/my-bookings')->assertRedirect('/login');
    }

    public function test_student_gets_403_on_admin_routes(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)->get('/admin')->assertForbidden();
        $this->actingAs($student)->get('/admin/users')->assertForbidden();
        $this->actingAs($student)->get('/admin/cities')->assertForbidden();
    }

    public function test_admin_gets_403_on_student_only_routes(): void
    {
        $admin = User::factory()->admin()->create();
        $ride = Ride::factory()->create();
        $student = User::factory()->create();

        $this->actingAs($admin)->get('/rides/create')->assertForbidden();
        $this->actingAs($admin)->post("/rides/{$ride->id}/bookings", ['seats' => 1])->assertForbidden();
        $this->actingAs($admin)->post("/users/{$student->id}/reports", ['reason' => 'Spam behavior in rides.'])->assertForbidden();
    }

    public function test_user_cannot_edit_cancel_or_complete_another_drivers_ride(): void
    {
        $driver = User::factory()->create();
        $other = User::factory()->create();
        $ride = Ride::factory()->for($driver, 'driver')->create();

        $this->actingAs($other)->get("/rides/{$ride->id}/edit")->assertForbidden();
        $this->actingAs($other)->put("/rides/{$ride->id}", [
            'from_location' => 'A',
            'to_location' => 'B',
            'ride_type' => 'local',
            'ride_date' => now()->addDay()->format('Y-m-d'),
            'ride_time' => '10:00',
            'total_seats' => 2,
            'price_per_seat' => 200,
        ])->assertForbidden();
        $this->actingAs($other)->post("/rides/{$ride->id}/cancel")->assertForbidden();
        $this->actingAs($other)->post("/rides/{$ride->id}/complete")->assertForbidden();
    }

    public function test_non_driver_cannot_accept_or_reject_booking(): void
    {
        $driver = User::factory()->create();
        $passenger = User::factory()->create();
        $outsider = User::factory()->create();
        $ride = Ride::factory()->for($driver, 'driver')->create();
        $booking = Booking::factory()->for($ride)->for($passenger, 'passenger')->create();

        $this->actingAs($passenger)->post("/bookings/{$booking->id}/accept")->assertForbidden();
        $this->actingAs($outsider)->post("/bookings/{$booking->id}/reject")->assertForbidden();
    }

    public function test_user_cannot_cancel_another_users_booking(): void
    {
        $passenger = User::factory()->create();
        $other = User::factory()->create();
        $booking = Booking::factory()->for($passenger, 'passenger')->create();

        $this->actingAs($other)->post("/bookings/{$booking->id}/cancel")->assertForbidden();
    }

    public function test_non_participant_and_rejected_passenger_cannot_access_ride_chat(): void
    {
        $driver = User::factory()->create();
        $outsider = User::factory()->create();
        $rejected = User::factory()->create();
        $ride = Ride::factory()->for($driver, 'driver')->create();
        Booking::factory()->rejected()->for($ride)->for($rejected, 'passenger')->create();

        $this->actingAs($outsider)->get("/rides/{$ride->id}/chat")->assertForbidden();
        $this->actingAs($outsider)->post("/rides/{$ride->id}/chat", ['body' => 'Hello'])->assertForbidden();
        $this->actingAs($rejected)->get("/rides/{$ride->id}/chat")->assertForbidden();
        $this->actingAs($rejected)->get("/rides/{$ride->id}/chat/messages")->assertForbidden();
    }

    public function test_male_user_cannot_view_or_book_women_only_ride(): void
    {
        $femaleDriver = User::factory()->female()->create();
        $maleUser = User::factory()->male()->create();
        $ride = Ride::factory()->womenOnly()->for($femaleDriver, 'driver')->create([
            'university_id' => $femaleDriver->university_id,
        ]);

        $this->actingAs($maleUser)->get("/rides/{$ride->id}")->assertNotFound();
        $this->actingAs($maleUser)->post("/rides/{$ride->id}/bookings", ['seats' => 1])->assertNotFound();
        $this->actingAs($maleUser)->get("/rides/{$ride->id}/chat")->assertNotFound();
    }
}
