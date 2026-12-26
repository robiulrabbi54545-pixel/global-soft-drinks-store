<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) config('store.admin.email', '');
        $password = (string) config('store.admin.password', '');
        $name = (string) config('store.admin.name', 'Store Admin');

        if ($email === '' || $password === '') {
            $this->command?->warn(
                'Skipping AdminUserSeeder: set ADMIN_EMAIL and ADMIN_PASSWORD in your .env file before seeding an admin account.'
            );

            return;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->password = Hash::make($password);
        $user->role = User::ROLE_ADMIN;
        $user->email_verified_at = now();
        $user->save();

        $this->command?->info("Admin account ready for {$email}.");
    }
}
