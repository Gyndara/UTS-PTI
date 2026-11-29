<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the initial demo admin account safely without hardcoding credentials.
     */
    public function run(): void
    {
        $name = env('ADMIN_DEMO_NAME', 'Administrator UNIKOM');
        $email = env('ADMIN_DEMO_EMAIL', 'admin@unikom.ac.id');
        $plainPassword = env('ADMIN_DEMO_PASSWORD');

        $generated = false;
        if (! is_string($plainPassword) || $plainPassword === '') {
            $plainPassword = Str::random(14);
            $generated = true;
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->name = $name;
        $admin->password = Hash::make($plainPassword);
        $admin->role = User::ROLE_ADMIN;
        $admin->email_verified_at = $admin->email_verified_at ?? now();
        $admin->save();

        if ($this->command) {
            $this->command->info("Admin demo account ensured for {$email}.");
            if ($generated) {
                $this->command->warn("ADMIN_DEMO_PASSWORD was not set in .env. Generated temporary password: {$plainPassword}");
                $this->command->warn('Set ADMIN_DEMO_PASSWORD in your local .env or change it immediately after login.');
            }
        }
    }
}
