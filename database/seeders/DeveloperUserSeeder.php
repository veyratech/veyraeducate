<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DeveloperUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'developer@veyraeducate.test'],
            [
                'name' => 'Dev Edu Nusantara',
                'password' => 'password',
                'role' => User::ROLE_DEVELOPER,
                'email_verified_at' => now(),
            ],
        );

        $this->command?->info('Developer user: developer@veyraeducate.test / password');
    }
}
