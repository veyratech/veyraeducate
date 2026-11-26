<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            PlanSeeder::class,
            AdminUserSeeder::class,
            SuperAdminUserSeeder::class,
            DeveloperUserSeeder::class,
            HomepageSectionSeeder::class,
            CbtWebAppSeeder::class,
            AppCatalogSeeder::class,
            AnnouncementSeeder::class,
            MarketingPagesSeeder::class,
            MarketplaceAppSeeder::class,
            AcademicSeeder::class,
        ]);

        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );
    }
}
