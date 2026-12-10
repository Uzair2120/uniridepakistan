<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\City;
use App\Models\University;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_registration_creates_student_normalizes_phone_and_sends_verification(): void
    {
        Notification::fake();

        $city = City::factory()->create();
        $university = University::factory()->for($city)->create();

        $response = $this->post('/register', [
            'name' => 'Ali Hassan',
            'email' => 'Ali.Hassan@lums.edu.pk',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'phone' => '03001234567',
            'gender' => 'male',
            'city_id' => $city->id,
            'university_id' => $university->id,
            'student_id' => 'LUMS-2026-01',
        ]);

        $response->assertRedirect('/rides');

        $user = User::query()->where('email', 'ali.hassan@lums.edu.pk')->firstOrFail();
        $this->assertSame(UserRole::Student, $user->role);
        $this->assertSame('+923001234567', $user->phone);
        $this->assertFalse($user->is_blocked);
        $this->assertNull($user->email_verified_at);

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_bad_email_domain_is_rejected(): void
    {
        $city = City::factory()->create();
        $university = University::factory()->for($city)->create();

        $response = $this->post('/register', [
            'name' => 'Ali Hassan',
            'email' => 'ali@gmail.com',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'phone' => '03001234567',
            'gender' => 'male',
            'city_id' => $city->id,
            'university_id' => $university->id,
            'student_id' => 'LUMS-2026-02',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['email' => 'ali@gmail.com']);
    }

    public function test_weak_password_is_rejected(): void
    {
        $city = City::factory()->create();
        $university = University::factory()->for($city)->create();

        $response = $this->post('/register', [
            'name' => 'Ali Hassan',
            'email' => 'ali@nust.edu.pk',
            'password' => 'weakpass',
            'password_confirmation' => 'weakpass',
            'phone' => '03001234567',
            'gender' => 'male',
            'city_id' => $city->id,
            'university_id' => $university->id,
            'student_id' => 'NUST-2026-01',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_role_and_blocked_status_cannot_be_injected_during_registration(): void
    {
        Notification::fake();

        $city = City::factory()->create();
        $university = University::factory()->for($city)->create();

        $this->post('/register', [
            'name' => 'Attacker Student',
            'email' => 'attacker@fast.edu.pk',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'phone' => '03001234568',
            'gender' => 'male',
            'city_id' => $city->id,
            'university_id' => $university->id,
            'student_id' => 'FAST-2026-01',
            'role' => 'admin',
            'is_blocked' => false,
            'email_verified_at' => now()->toDateTimeString(),
        ])->assertRedirect('/rides');

        $user = User::query()->where('email', 'attacker@fast.edu.pk')->firstOrFail();
        $this->assertSame(UserRole::Student, $user->role);
        $this->assertNull($user->email_verified_at);
    }

    public function test_sixth_login_attempt_is_throttled(): void
    {
        $user = User::factory()->create([
            'email' => 'student@lums.edu.pk',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'WrongPassword1',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'WrongPassword1',
        ])->assertStatus(429);
    }

    public function test_blocked_user_cannot_log_in_and_active_session_is_ended(): void
    {
        $blockedUser = User::factory()->blocked()->create([
            'email' => 'blocked@lums.edu.pk',
            'password' => bcrypt('StrongPass123'),
        ]);

        $this->post('/login', [
            'email' => $blockedUser->email,
            'password' => 'StrongPass123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $activeUser = User::factory()->create();
        $this->actingAs($activeUser);

        $activeUser->is_blocked = true;
        $activeUser->save();

        $this->get('/rides')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_unverified_user_is_redirected_to_verification_notice(): void
    {
        $unverified = User::factory()->unverified()->create();

        $this->actingAs($unverified)
            ->get('/rides')
            ->assertRedirect(route('verification.notice'));
    }

    public function test_registration_and_password_reset_are_rate_limited(): void
    {
        $city = City::factory()->create();
        $university = University::factory()->for($city)->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/register', [
                'name' => 'Bad User',
                'email' => "bad{$i}@gmail.com",
                'password' => 'StrongPass123',
                'password_confirmation' => 'StrongPass123',
                'phone' => '03001234567',
                'gender' => 'male',
                'city_id' => $city->id,
                'university_id' => $university->id,
                'student_id' => "ID-{$i}",
            ]);
        }

        $this->post('/register', [
            'name' => 'Sixth User',
            'email' => 'sixth@gmail.com',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'phone' => '03001234567',
            'gender' => 'male',
            'city_id' => $city->id,
            'university_id' => $university->id,
            'student_id' => 'ID-6',
        ])->assertStatus(429);

        for ($i = 0; $i < 3; $i++) {
            $this->post('/forgot-password', ['email' => 'nobody@edu.pk']);
        }

        $this->post('/forgot-password', ['email' => 'nobody@edu.pk'])
            ->assertStatus(429);
    }

    public function test_auth_pages_render_cleanly(): void
    {
        City::factory()->hasUniversities(1)->create();

        $this->get('/login')->assertOk()->assertSee('Welcome back');
        $this->get('/register')->assertOk()->assertSee('Create your student account');
        $this->get('/forgot-password')->assertOk()->assertSee('Reset your password');

        $unverified = User::factory()->unverified()->create();
        $this->actingAs($unverified)->get('/email/verify')->assertOk()->assertSee('Verify your email address');
    }

    public function test_duplicate_student_id_is_rejected_globally_and_case_insensitively(): void
    {
        $city = City::factory()->create();
        $uniA = University::factory()->for($city)->create();
        $uniB = University::factory()->for($city)->create();

        User::factory()->create([
            'university_id' => $uniA->id,
            'student_id' => 'FA24-BCS-101',
        ]);

        // Duplicate at a different university with lowercase casing must still be rejected
        $this->post('/register', [
            'name' => 'Duplicate Student',
            'email' => 'dup@nust.edu.pk',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'phone' => '03001234569',
            'gender' => 'male',
            'city_id' => $city->id,
            'university_id' => $uniB->id,
            'student_id' => 'fa24-bcs-101',
        ])->assertSessionHasErrors('student_id');
    }
}
