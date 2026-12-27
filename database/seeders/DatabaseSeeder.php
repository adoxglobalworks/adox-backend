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
     * Creates the default admin user only.
     * CRI Page CMS seeders have been removed; Adox manages pages in Next.js
     * and services, blogs, portfolios, and careers via API.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'support@adoxglobal.com')],
            [
                'name'     => env('ADMIN_NAME', 'Adox Support'),
                'email'    => env('ADMIN_EMAIL', 'support@adoxglobal.com'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'AdoxApiServer#@3036#@')),
            ]
        );

        $this->call(ServiceSeeder::class);
        $this->call(PortfolioSeeder::class);
    }
}
