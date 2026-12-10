<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\RideStatus;
use App\Models\Booking;
use App\Models\City;
use App\Models\Message;
use App\Models\Report;
use App\Models\Review;
use App\Models\Ride;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_blocking_user_cancels_their_upcoming_rides_and_bookings(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create();
        $otherDriver = User::factory()->create();
        $passenger = User::factory()->create();

        $targetRide = Ride::factory()->for($target, 'driver')->create();
        $passengerBookingOnTargetRide = Booking::factory()->accepted()->for($targetRide)->for($passenger, 'passenger')->create();

        $otherRide = Ride::factory()->full()->for($otherDriver, 'driver')->create(['total_seats' => 2, 'available_seats' => 0]);
        $targetBookingOnOtherRide = Booking::factory()->accepted()->for($otherRide)->for($target, 'passenger')->create(['seats' => 1]);

        $this->actingAs($admin)->post("/admin/users/{$target->id}/block")->assertRedirect();

        $this->assertTrue($target->fresh()->is_blocked);
        $this->assertSame(RideStatus::Cancelled, $targetRide->fresh()->status);
        $this->assertSame(BookingStatus::Cancelled, $passengerBookingOnTargetRide->fresh()->status);
        $this->assertSame(BookingStatus::Cancelled, $targetBookingOnOtherRide->fresh()->status);
        $this->assertSame(1, $otherRide->fresh()->available_seats);
        $this->assertSame(RideStatus::Open, $otherRide->fresh()->status);
    }

    public function test_admin_cannot_block_self_or_another_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();

        $this->actingAs($admin)->post("/admin/users/{$admin->id}/block")->assertForbidden();
        $this->actingAs($admin)->post("/admin/users/{$otherAdmin->id}/block")->assertForbidden();
    }

    public function test_city_and_university_in_use_cannot_be_deleted_and_crud_works(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/cities', [
            'name' => 'Taxila',
            'province' => 'Punjab',
        ])->assertRedirect(route('admin.cities.index'));

        $city = City::query()->where('name', 'Taxila')->firstOrFail();

        $this->actingAs($admin)->post('/admin/universities', [
            'city_id' => $city->id,
            'name' => 'UET Taxila',
        ])->assertRedirect(route('admin.universities.index'));

        $university = University::query()->where('name', 'UET Taxila')->firstOrFail();

        // City with university cannot be deleted
        $this->actingAs($admin)->delete("/admin/cities/{$city->id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('cities', ['id' => $city->id]);

        // University with user cannot be deleted
        $student = User::factory()->create(['university_id' => $university->id]);
        $this->actingAs($admin)->delete("/admin/universities/{$university->id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('universities', ['id' => $university->id]);

        // Deleting unused university and then city succeeds
        $student->delete();
        $this->actingAs($admin)->delete("/admin/universities/{$university->id}")
            ->assertRedirect(route('admin.universities.index'));
        $this->actingAs($admin)->delete("/admin/cities/{$city->id}")
            ->assertRedirect(route('admin.cities.index'));
    }

    public function test_admin_dashboard_and_ride_cancellation_work(): void
    {
        $admin = User::factory()->admin()->create();
        $ride = Ride::factory()->create();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Admin Dashboard');
        $this->actingAs($admin)->post("/admin/rides/{$ride->id}/cancel")->assertRedirect();

        $this->assertSame(RideStatus::Cancelled, $ride->fresh()->status);
    }

    public function test_admin_can_delete_student_with_related_records_and_cannot_delete_admins(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();
        $target = User::factory()->create();
        $otherDriver = User::factory()->create();

        // Target owns a ride, has an accepted booking on another driver's full ride, messages, review, and report
        $targetRide = Ride::factory()->for($target, 'driver')->create();
        $otherRide = Ride::factory()->full()->for($otherDriver, 'driver')->create(['total_seats' => 2, 'available_seats' => 0]);
        $targetBooking = Booking::factory()->accepted()->for($otherRide)->for($target, 'passenger')->create(['seats' => 1]);
        Message::factory()->for($otherRide)->for($target, 'sender')->create(['booking_id' => $targetBooking->id]);
        Review::factory()->for($target, 'reviewer')->for($otherDriver, 'reviewee')->create();
        Report::factory()->for($otherDriver, 'reporter')->for($target, 'reportedUser')->create();

        // Admin cannot delete self or another admin
        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")->assertForbidden();
        $this->actingAs($admin)->delete("/admin/users/{$otherAdmin->id}")->assertForbidden();

        // Deleting student removes user & dependent rows and restores seat on other driver's ride
        $this->actingAs($admin)->delete("/admin/users/{$target->id}")->assertRedirect();

        $this->assertDatabaseMissing('users', ['id' => $target->id]);
        $this->assertDatabaseMissing('rides', ['id' => $targetRide->id]);
        $this->assertSame(1, $otherRide->fresh()->available_seats);
        $this->assertSame(RideStatus::Open, $otherRide->fresh()->status);
    }

    public function test_admin_can_bulk_cancel_rides(): void
    {
        $admin = User::factory()->admin()->create();
        $ride1 = Ride::factory()->create();
        $ride2 = Ride::factory()->create();
        $ride3 = Ride::factory()->create();

        $this->actingAs($admin)->post('/admin/rides/bulk-cancel', [
            'ride_ids' => [$ride1->id, $ride2->id],
        ])->assertRedirect();

        $this->assertSame(RideStatus::Cancelled, $ride1->fresh()->status);
        $this->assertSame(RideStatus::Cancelled, $ride2->fresh()->status);
        $this->assertSame(RideStatus::Open, $ride3->fresh()->status);
    }
}
