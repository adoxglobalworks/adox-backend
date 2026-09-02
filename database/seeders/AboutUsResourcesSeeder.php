<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;

class AboutUsResourcesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $page = Page::where('page_key', 'about-us')->first();
        
        if ($page) {
            $section = PageSection::updateOrCreate(
                [
                    'page_id'     => $page->id,
                    'section_key' => 'resources'
                ],
                [
                    'section_name' => 'More About Us',
                    'sort_order'   => 8,
                    'is_active'    => true
                ]
            );

            $contents = [
                'section_label' => 'RESOURCES',
                'heading'       => 'More About cri',
                'button_text'   => 'VISIT OUR MEDIA HUB',
                'button_url'    => '/media',
            ];

            foreach ($contents as $fieldName => $fieldValue) {
                $section->contents()->updateOrCreate(
                    ['field_name' => $fieldName],
                    ['field_value' => $fieldValue]
                );
            }
        }
    }
}
