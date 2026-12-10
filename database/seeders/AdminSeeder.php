<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Seed the application admin user from configuration.
     */
    public function run(): void
    {
        $name = trim((string) config('uniride.admin.name', 'Admin'));
        $email = strtolower(trim((string) config('uniride.admin.email', '')));
        $password = (string) config('uniride.admin.password', '');

        if ($email === '' || $password === '') {
            throw new RuntimeException('ADMIN_EMAIL and ADMIN_PASSWORD must be configured before running AdminSeeder.');
        }

        if (app()->isProduction() && strlen($password) < 12) {
            throw new RuntimeException('ADMIN_PASSWORD must be at least 12 characters in production.');
        }

        $admin = User::query()->where('email', $email)->first() ?? new User;
        $admin->name = $name !== '' ? $name : 'Admin';
        $admin->email = $email;
        $admin->password = Hash::make($password);
        $admin->role = UserRole::Admin;
        $admin->email_verified_at = now();
        $admin->is_blocked = false;
        $admin->save();
    }
}
