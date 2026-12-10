<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\City;
use App\Models\Ride;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketingAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_marketing_pages_render_successfully(): void
    {
        $city = City::factory()->create(['name' => 'Lahore', 'province' => 'Punjab']);
        University::factory()->for($city)->create(['name' => 'LUMS']);

        $this->get(route('home'))->assertOk()->assertSee('UniRide');
        $this->get(route('pages.how-it-works'))->assertOk()->assertSee('How It Works');
        $this->get(route('pages.safety'))->assertOk()->assertSee('Women-Only');
        $this->get(route('pages.campuses'))->assertOk()->assertSee('LUMS');
        $this->get(route('pages.about'))->assertOk()->assertSee('UniRide');

        $student = User::factory()->create(['university_id' => $city->universities()->first()->id]);
        $this->actingAs($student)->get(route('home'))->assertOk()->assertSee('Launch Student Dashboard');
    }

    public function test_student_dashboard_displays_schedules_and_filters_women_only_suggestions(): void
    {
        $city = City::factory()->create(['name' => 'Islamabad', 'province' => 'ICT']);
        $university = University::factory()->for($city)->create(['name' => 'NUST']);

        $student = User::factory()->male()->create(['university_id' => $university->id]);
        $femaleDriver = User::factory()->female()->create(['university_id' => $university->id]);
        $maleDriver = User::factory()->male()->create(['university_id' => $university->id]);

        Ride::factory()->create([
            'driver_id' => $student->id,
            'university_id' => $university->id,
            'from_location' => 'F-10 Markaz',
            'to_location' => 'NUST Gate 1',
            'ride_date' => now()->addDay()->toDateString(),
        ]);

        $bookedRide = Ride::factory()->create([
            'driver_id' => $maleDriver->id,
            'university_id' => $university->id,
            'from_location' => 'G-11 Markaz',
            'to_location' => 'NUST Gate 2',
            'ride_date' => now()->addDays(2)->toDateString(),
        ]);

        Booking::factory()->create([
            'ride_id' => $bookedRide->id,
            'passenger_id' => $student->id,
        ]);

        Ride::factory()->create([
            'driver_id' => $maleDriver->id,
            'university_id' => $university->id,
            'from_location' => 'Bahria Town',
            'to_location' => 'NUST Gate 4',
            'ride_date' => now()->addDays(3)->toDateString(),
            'women_only' => false,
        ]);

        Ride::factory()->womenOnly()->create([
            'driver_id' => $femaleDriver->id,
            'university_id' => $university->id,
            'from_location' => 'Secret Female Route',
            'to_location' => 'NUST Hostel',
            'ride_date' => now()->addDays(3)->toDateString(),
        ]);

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('F-10 Markaz')
            ->assertSee('G-11 Markaz')
            ->assertSee('Bahria Town')
            ->assertDontSee('Secret Female Route');
    }

    public function test_admin_is_redirected_from_student_dashboard_to_admin_console(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }
}
