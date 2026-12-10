<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\City;
use App\Models\Ride;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_present_on_web_responses(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'geolocation=(), camera=(), microphone=()');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
    }

    public function test_custom_error_pages_reveal_no_stack_trace(): void
    {
        $student = User::factory()->create();

        $forbidden = $this->actingAs($student)->get('/admin');
        $forbidden->assertStatus(403)
            ->assertSee('Access Denied')
            ->assertDontSee('vendor/laravel')
            ->assertDontSee('Stack trace');

        $notFound = $this->actingAs($student)->get('/rides/999999');
        $notFound->assertStatus(404)
            ->assertSee('Page Not Found')
            ->assertDontSee('Stack trace');

        Route::get('/_test-500-error', fn () => abort(500));
        $serverError = $this->get('/_test-500-error');
        $serverError->assertStatus(500)
            ->assertSee('Something Went Wrong')
            ->assertDontSee('Stack trace');
    }

    public function test_mass_assignment_of_protected_fields_has_no_effect(): void
    {
        $uniA = University::factory()->create();
        $uniB = University::factory()->create();

        $user = new User([
            'name' => 'Student One',
            'email' => 'student1@edu.pk',
            'password' => 'SecretPass123',
            'role' => UserRole::Admin->value,
            'is_blocked' => true,
            'email_verified_at' => now(),
            'university_id' => $uniB->id,
        ]);

        $this->assertNull($user->role);
        $this->assertNull($user->is_blocked);
        $this->assertNull($user->email_verified_at);
        $this->assertNull($user->university_id);

        $ride = new Ride([
            'from_location' => 'A',
            'to_location' => 'B',
            'driver_id' => 999,
            'university_id' => $uniA->id,
            'series_id' => 'fake-series',
        ]);

        $this->assertNull($ride->driver_id);
        $this->assertNull($ride->university_id);
        $this->assertNull($ride->series_id);
    }

    public function test_city_universities_json_endpoint_is_throttled(): void
    {
        $city = City::factory()->create();
        University::factory()->for($city)->create(['name' => 'Test University']);

        for ($i = 0; $i < 30; $i++) {
            $this->getJson("/cities/{$city->id}/universities")
                ->assertOk()
                ->assertJsonFragment(['name' => 'Test University']);
        }

        $this->getJson("/cities/{$city->id}/universities")
            ->assertStatus(429);
    }

    public function test_https_reverse_proxy_requests_emit_https_links_and_relative_vite_assets(): void
    {
        $response = $this->withHeaders([
            'Host' => 'demo-tunnel.trycloudflare.com',
            'X-Forwarded-Host' => 'demo-tunnel.trycloudflare.com',
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Port' => '443',
        ])->get('/');

        $response->assertOk();
        $html = (string) $response->getContent();

        $this->assertStringContainsString('href="/build/assets/', $html);
        $this->assertStringContainsString('https://demo-tunnel.trycloudflare.com/login', $html);
        $this->assertStringNotContainsString('http://demo-tunnel.trycloudflare.com', $html);
    }
}
