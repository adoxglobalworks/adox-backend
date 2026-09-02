<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Creates the default admin user.
     * Change the credentials in your .env or update this seeder before deploying.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin',
                'email'    => 'admin@example.com',
                'password' => Hash::make('password'),
            ]
        );

        $this->call(CmsPageSeeder::class);
        $this->call(AboutUsResourcesSeeder::class);
        $this->call(InsightSeeder::class);
        $this->call(InsightDemoSeeder::class);
        $this->call(CapabilitySeeder::class);
        $this->call(CareerSeeder::class);
        $this->call(ContactSeeder::class);
        $this->call(HeroSlideSeeder::class);
        $this->call(HomepageSeeder::class);
        $this->call(CapabilitiesPageSeeder::class);
        $this->call(IndustriesPageSeeder::class);
        $this->call(InsightsPageSeeder::class);
        $this->call(NewsPageSeeder::class);
    }
}
