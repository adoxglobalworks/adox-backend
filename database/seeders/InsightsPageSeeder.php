<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class InsightsPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure public directories exist
        Storage::disk('public')->makeDirectory('pages');

        // Helper to write a simple SVG file for mock images
        $writeMockSvg = function (string $path, string $text, string $bgColor = '#f3f4f6', string $textColor = '#4b5563', int $w = 200, int $h = 80) {
            $svgContent = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="{$w}" height="{$h}" viewBox="0 0 {$w} {$h}">
  <rect width="100%" height="100%" fill="{$bgColor}"/>
  <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-family="sans-serif" font-size="16" font-weight="bold" fill="{$textColor}">{$text}</text>
</svg>
SVG;
            Storage::disk('public')->put($path, $svgContent);
        };

        // Seed mock images (SVGs)
        $writeMockSvg('pages/insights_hero_bg.jpg', 'Insights Hero Cover', '#0f172a', '#ffffff', 1920, 600);
        $writeMockSvg('pages/insights_card1.jpg', 'Our Capabilities', '#3b82f6', '#ffffff', 400, 300);
        $writeMockSvg('pages/insights_card2.jpg', 'Industries We Serve', '#10b981', '#ffffff', 400, 300);
        $writeMockSvg('pages/insights_card3.jpg', 'Insights', '#f59e0b', '#ffffff', 400, 300);

        // 2. Create Insights CMS Page
        $page = Page::updateOrCreate(
            ['page_key' => 'insights'],
            [
                'title'            => 'Insights',
                'slug'             => 'insights',
                'status'           => 'active',
                'meta_title'       => 'Insights & Corporate Reports | Crossroads Insurance Brokers (CRI)',
                'meta_description' => 'Browse the latest industry insights, advisory documents, and corporate reports tailored to your sector challenges.',
                'meta_keywords'    => 'insights, insurance reports, risk analysis, research papers',
                'canonical_url'    => 'http://localhost/pages/insights',
                'schema_json'      => [
                    '@context' => 'https://schema.org',
                    '@type'    => 'WebPage',
                    'name'     => 'Insights - Crossroads Insurance Brokers'
                ]
            ]
        );

        // 3. Predefined Sections
        $sections = [
            [
                'key'   => 'hero',
                'name'  => 'Hero Banner',
                'order' => 1,
                'contents' => [
                    'hero_title'            => 'Insights and Advice, Tailored to Your Needs',
                    'hero_subtitle'         => 'All Insights',
                    'hero_background_image' => 'pages/insights_hero_bg.jpg',
                ]
            ],
            [
                'key'   => 'cta',
                'name'  => 'Contact CTA',
                'order' => 2,
                'contents' => [
                    'section_label' => 'Get Started',
                    'title'         => "Let's discuss how we can secure your corporate future.",
                    'description'   => 'Connect with our advisory teams to explore tailored insurance, risk mitigation, and specialty programs built around your specific enterprise footprint.',
                    'button_text'   => 'Get in Touch',
                    'button_url'    => '/ae-en/contact',
                ]
            ],
            [
                'key'      => 'more_about_cri',
                'name'     => 'More About CRI Cards',
                'order'    => 3,
                'contents' => [
                    'section_button_text' => 'About Our Story',
                    'section_button_url'  => '/ae-en/about',
                ],
                'items' => [
                    [
                        'title'       => 'Our Capabilities',
                        'subtitle'    => 'Explore',
                        'description' => 'For investors, analysts, job seekers, and media seeking financials, governance, leadership, news, and careers.',
                        'image'       => 'pages/insights_card1.jpg',
                        'button_text' => 'Learn More',
                        'button_url'  => '/ae-en/capabilities'
                    ],
                    [
                        'title'       => 'Industries We Serve',
                        'subtitle'    => 'Explore',
                        'description' => 'For investors, analysts, job seekers, and media seeking financials, governance, leadership, news, and careers.',
                        'image'       => 'pages/insights_card2.jpg',
                        'button_text' => 'Learn More',
                        'button_url'  => '/ae-en/industries'
                    ],
                    [
                        'title'       => 'Insights',
                        'subtitle'    => 'Explore',
                        'description' => 'For investors, analysts, job seekers, and media seeking financials, governance, leadership, news, and careers.',
                        'image'       => 'pages/insights_card3.jpg',
                        'button_text' => 'Learn More',
                        'button_url'  => '/ae-en/insights'
                    ]
                ]
            ]
        ];

        // 4. Populate Sections & Children
        foreach ($sections as $secData) {
            $section = PageSection::updateOrCreate(
                [
                    'page_id'     => $page->id,
                    'section_key' => $secData['key']
                ],
                [
                    'section_name' => $secData['name'],
                    'sort_order'   => $secData['order'],
                    'is_active'    => true
                ]
            );

            // Seed contents
            foreach ($secData['contents'] as $fName => $fVal) {
                $section->contents()->updateOrCreate(
                    ['field_name' => $fName],
                    ['field_value' => $fVal]
                );
            }

            // Seed items
            if (isset($secData['items'])) {
                foreach ($secData['items'] as $index => $itemVal) {
                    $section->items()->updateOrCreate(
                        [
                            'title' => $itemVal['title']
                        ],
                        array_merge($itemVal, [
                            'sort_order' => $index,
                            'status'     => true
                        ])
                    );
                }
            }
        }
    }
}
