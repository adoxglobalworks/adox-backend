<?php

namespace Database\Seeders;

use App\Models\PortfolioCategory;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Seed Adox Global portfolio categories matching adox-frontend/app/portfolio/page.jsx.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Social Media', 'slug' => 'social', 'sort_order' => 1],
            ['name' => 'Websites', 'slug' => 'web', 'sort_order' => 2],
            ['name' => 'Branding', 'slug' => 'branding', 'sort_order' => 3],
            ['name' => 'Ads', 'slug' => 'ads', 'sort_order' => 4],
            ['name' => 'Photo & Video', 'slug' => 'photo', 'sort_order' => 5],
        ];

        foreach ($categories as $cat) {
            PortfolioCategory::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name'       => $cat['name'],
                    'sort_order' => $cat['sort_order'],
                    'status'     => true,
                ]
            );
        }
    }
}
