<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Models\Booking;
use App\Models\Report;
use App\Models\Review;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewAndReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_review_rules_and_average_rating_update(): void
    {
        $driver = User::factory()->create(['email' => 'driver.secret@edu.pk', 'phone' => '+923001234567']);
        $acceptedPassenger = User::factory()->create();
        $pendingPassenger = User::factory()->create();

        $openRide = Ride::factory()->for($driver, 'driver')->create();
        Booking::factory()->accepted()->for($openRide)->for($acceptedPassenger, 'passenger')->create();

        // Cannot review before ride completion
        $this->actingAs($acceptedPassenger)->post("/rides/{$openRide->id}/reviews", [
            'reviewee_id' => $driver->id,
            'rating' => 5,
        ])->assertSessionHas('error');

        $completedRide = Ride::factory()->completed()->for($driver, 'driver')->create();
        Booking::factory()->accepted()->for($completedRide)->for($acceptedPassenger, 'passenger')->create();
        Booking::factory()->for($completedRide)->for($pendingPassenger, 'passenger')->create();

        // Pending passenger cannot review
        $this->actingAs($pendingPassenger)->post("/rides/{$completedRide->id}/reviews", [
            'reviewee_id' => $driver->id,
            'rating' => 5,
        ])->assertSessionHas('error');

        // Rating outside 1..5 fails validation
        $this->actingAs($acceptedPassenger)->post("/rides/{$completedRide->id}/reviews", [
            'reviewee_id' => $driver->id,
            'rating' => 6,
        ])->assertSessionHasErrors('rating');

        // Valid review by accepted passenger
        $this->actingAs($acceptedPassenger)->post("/rides/{$completedRide->id}/reviews", [
            'reviewee_id' => $driver->id,
            'rating' => 4,
            'comment' => 'Safe and punctual drive.',
        ])->assertSessionHas('success');

        // Duplicate pair rejected
        $this->actingAs($acceptedPassenger)->post("/rides/{$completedRide->id}/reviews", [
            'reviewee_id' => $driver->id,
            'rating' => 5,
        ])->assertSessionHas('error');

        // Second completed ride updates average rating
        $secondRide = Ride::factory()->completed()->for($driver, 'driver')->create();
        Booking::factory()->accepted()->for($secondRide)->for($acceptedPassenger, 'passenger')->create();
        $this->actingAs($acceptedPassenger)->post("/rides/{$secondRide->id}/reviews", [
            'reviewee_id' => $driver->id,
            'rating' => 5,
        ])->assertSessionHas('success');

        $this->assertSame(2, Review::query()->where('reviewee_id', $driver->id)->count());

        // Public profile shows updated average (4.5) and hides email & phone
        $this->actingAs($acceptedPassenger)->get("/users/{$driver->id}")
            ->assertOk()
            ->assertSee('4.5')
            ->assertSee('(2)')
            ->assertDontSee('driver.secret@edu.pk')
            ->assertDontSee('+923001234567');
    }

    public function test_student_cannot_report_self_and_admin_can_resolve_report(): void
    {
        $reporter = User::factory()->create();
        $reported = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($reporter)->post("/users/{$reporter->id}/reports", [
            'reason' => 'Trying to report myself for testing.',
        ])->assertForbidden();

        $this->actingAs($reporter)->post("/users/{$reported->id}/reports", [
            'reason' => 'Driver cancelled at the last minute without notice.',
        ])->assertRedirect(route('users.show', $reported));

        $report = Report::query()->firstOrFail();
        $this->assertSame(ReportStatus::Open, $report->status);

        $this->actingAs($admin)->post("/admin/reports/{$report->id}/resolve", [
            'block_user' => '1',
        ])->assertRedirect();

        $report->refresh();
        $this->assertSame(ReportStatus::Resolved, $report->status);
        $this->assertSame($admin->id, $report->resolved_by);
        $this->assertTrue($reported->fresh()->is_blocked);
    }
}
