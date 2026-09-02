<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class HeroSlideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure hero directory exists on the public disk
        Storage::disk('public')->makeDirectory('hero');

        // Helper to write a simple SVG file for mock images
        $writeMockSvg = function (string $path, string $text, string $bgColor = '#f3f4f6', string $textColor = '#4b5563', int $w = 200, int $h = 80) {
            $svgContent = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="{$w}" height="{$h}" viewBox="0 0 {$w} {$h}">
  <rect width="100%" height="100%" fill="{$bgColor}"/>
  <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-family="sans-serif" font-size="28" font-weight="bold" fill="{$textColor}">{$text}</text>
</svg>
SVG;
            Storage::disk('public')->put($path, $svgContent);
        };

        // Generate slide background images
        $writeMockSvg('hero/hero_capabilities_bg.svg', 'Capabilities Story Background', '#0f172a', '#38bdf8', 1920, 1080);
        $writeMockSvg('hero/hero_industries_bg.svg', 'Industries Story Background', '#1e293b', '#fb7185', 1920, 1080);
        $writeMockSvg('hero/hero_insights_bg.svg', 'Insights Story Background', '#020617', '#34d399', 1920, 1080);

        // Generate slide thumbnail cards
        $writeMockSvg('hero/hero_capabilities_thumb.svg', 'Capabilities', '#1e293b', '#38bdf8', 240, 160);
        $writeMockSvg('hero/hero_industries_thumb.svg', 'Industries', '#1e293b', '#fb7185', 240, 160);
        $writeMockSvg('hero/hero_insights_thumb.svg', 'Insights', '#1e293b', '#34d399', 240, 160);

        // Seed Slide data
        $slides = [
            [
                'title'            => 'Passion for Excellence',
                'description'      => 'Bespoke risk transfer, claims management, and global insurer access tailored to protect your business.',
                'thumbnail_title'  => 'Capabilities',
                'background_image' => 'hero_capabilities_bg.svg',
                'thumbnail_image'  => 'hero_capabilities_thumb.svg',
                'cta_text'         => 'Explore Our Story',
                'cta_url'          => '/capabilities',
                'sort_order'       => 1,
                'is_active'        => true,
            ],
            [
                'title'            => 'Engineering Future Industries',
                'description'      => 'In-depth sector expertise across maritime, construction, technology, and commercial real estate.',
                'thumbnail_title'  => 'Industries',
                'background_image' => 'hero_industries_bg.svg',
                'thumbnail_image'  => 'hero_industries_thumb.svg',
                'cta_text'         => 'Explore Industries',
                'cta_url'          => '/industries',
                'sort_order'       => 2,
                'is_active'        => true,
            ],
            [
                'title'            => 'Strategic Insights for Growth',
                'description'      => 'Stay ahead with our latest research, whitepapers, and market intelligence on risk landscapes.',
                'thumbnail_title'  => 'Insights',
                'background_image' => 'hero_insights_bg.svg',
                'thumbnail_image'  => 'hero_insights_thumb.svg',
                'cta_text'         => 'Explore Insights',
                'cta_url'          => '/insights',
                'sort_order'       => 3,
                'is_active'        => true,
            ],
        ];

        // Wipe existing to keep it clean
        HeroSlide::truncate();

        foreach ($slides as $slide) {
            HeroSlide::create($slide);
        }
    }
}
