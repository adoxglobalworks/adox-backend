<?php

namespace Database\Seeders;

use App\Models\PageSection;
use App\Models\PageSectionItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class AddCapabilitySectionItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find page section by ID 15, or fallback by key 'capabilities' on home-page
        $section = PageSection::find(15);

        if (!$section) {
            $section = PageSection::where('section_key', 'capabilities')
                ->whereHas('page', function ($query) {
                    $query->where('page_key', 'home-page');
                })
                ->first();
        }

        if (!$section) {
            $this->command->error('Page section with ID 15 or key capabilities not found.');
            return;
        }

        // Check if item already exists to prevent duplicate entries
        $itemTitle = 'Specialized Risk Solutions';
        $existingItem = $section->items()->where('title', $itemTitle)->first();

        if ($existingItem) {
            $this->command->info('Section item "' . $itemTitle . '" already exists in page_section_id ' . $section->id . '.');
            return;
        }

        $nextSortOrder = ($section->items()->max('sort_order') ?? -1) + 1;

        $newItem = $section->items()->create([
            'page_section_id' => $section->id,
            'title'           => $itemTitle,
            'subtitle'        => '100+',
            'description'     => 'Customized risk advisory, specialty lines, and institutional risk management strategies.',
            'image'           => 'pages/hero_capabilities_specialty.svg',
            'icon'            => 'Specialty Risk',
            'button_text'     => 'Learn More',
            'button_url'      => '/capabilities/specialty',
            'sort_order'      => $nextSortOrder,
            'status'          => true,
        ]);

        if ($section->page) {
            Cache::forget("page_{$section->page->page_key}");
        }

        $this->command->info('Successfully added new page_section_item (ID: ' . $newItem->id . ') for page_section_id ' . $section->id . '.');
    }
}
