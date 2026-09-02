<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class HomepageSeeder extends Seeder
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
        $writeMockSvg('pages/hero_capabilities_corp.svg', 'Corporate Solutions Cover', '#1e3a8a', '#ffffff', 400, 300);
        $writeMockSvg('pages/hero_capabilities_personal.svg', 'Personal Solutions Cover', '#3b82f6', '#ffffff', 400, 300);
        $writeMockSvg('pages/hero_capabilities_sme.svg', 'SME Solutions Cover', '#10b981', '#ffffff', 400, 300);
        $writeMockSvg('pages/edge_video_thumbnail.svg', 'Our Edge Video Cover', '#0f172a', '#94a3b8', 800, 450);

        $writeMockSvg('pages/industry_maritime.svg', 'Maritime & Logistics', '#1e293b', '#ffffff', 200, 120);
        $writeMockSvg('pages/industry_aviation.svg', 'Aviation & Aerospace', '#1e293b', '#ffffff', 200, 120);
        $writeMockSvg('pages/industry_energy.svg', 'Energy & Power', '#1e293b', '#ffffff', 200, 120);
        $writeMockSvg('pages/industry_construction.svg', 'Construction & Engineering', '#1e293b', '#ffffff', 200, 120);
        $writeMockSvg('pages/industry_technology.svg', 'Technology & Cyber', '#1e293b', '#ffffff', 200, 120);
        $writeMockSvg('pages/industry_real_estate.svg', 'Commercial Real Estate', '#1e293b', '#ffffff', 200, 120);

        // 2. Create CMS Page
        $page = Page::updateOrCreate(
            ['page_key' => 'home-page'],
            [
                'title'            => 'Home Page',
                'slug'             => 'home-page',
                'status'           => 'active',
                'meta_title'       => 'Crossroads Insurance Brokers | Tailored Corporate Risk Transfer Solutions',
                'meta_description' => 'Crossroads Insurance Brokers delivers tailormade risk management, claims advocacy and corporate insurance advisory globally.',
                'meta_keywords'    => 'insurance, risk management, brokers, business solutions, corporate health, reinsurance',
                'canonical_url'    => 'http://localhost/pages/home-page',
                'schema_json'      => [
                    '@context' => 'https://schema.org',
                    '@type'    => 'WebPage',
                    'name'     => 'Homepage - Crossroads Insurance Brokers'
                ]
            ]
        );

        // 3. Define Sections Data
        $sections = [
            [
                'key'   => 'expertise',
                'name'  => 'Our Expertise',
                'order' => 1,
                'contents' => [
                    'section_label' => 'Our Expertise',
                    'heading'       => 'Insurance is done right at cri built on trust and expertise',
                    'description'   => 'We deliver dynamic risk and insurance solutions designed to protect your business. Our experts specialize in risk identification, assessment, mitigation, and transfer, ensuring you get the most effective coverages.',
                    'button_text'   => 'Explore Our Capabilities',
                    'button_url'    => '/capabilities',
                ]
            ],
            [
                'key'   => 'capabilities',
                'name'  => 'Our Capabilities',
                'order' => 2,
                'contents' => [
                    'section_label' => 'Our Capabilities',
                    'heading'       => 'What we offer to make your life stress-free',
                    'description'   => 'We provide tailored insurance solutions across corporate, personal, and SME sectors.',
                ],
                'items' => [
                    [
                        'title'       => 'Corporate Solutions',
                        'subtitle'    => '15K',
                        'description' => 'Tailored risk and insurance packages for mid-to-large scale corporate organizations.',
                        'image'       => 'pages/hero_capabilities_corp.svg',
                        'icon'        => 'Corporate Clients',
                        'button_text' => 'Learn More',
                        'button_url'  => '/capabilities/corporate'
                    ],
                    [
                        'title'       => 'Personal Solutions',
                        'subtitle'    => '500+',
                        'description' => 'Protecting your personal assets, health, and family with flexible policies.',
                        'image'       => 'pages/hero_capabilities_personal.svg',
                        'icon'        => 'Individual Policies',
                        'button_text' => 'Learn More',
                        'button_url'  => '/capabilities/personal'
                    ],
                    [
                        'title'       => 'SME Solutions',
                        'subtitle'    => '40+',
                        'description' => 'Dynamic, scalable coverage packages for small and medium-sized businesses.',
                        'image'       => 'pages/hero_capabilities_sme.svg',
                        'icon'        => 'SME Partnerships',
                        'button_text' => 'Learn More',
                        'button_url'  => '/capabilities/sme'
                    ],
                    [
                        'title'       => 'Specialized Risk Solutions',
                        'subtitle'    => '100+',
                        'description' => 'Customized risk advisory, specialty lines, and institutional risk management strategies.',
                        'image'       => 'pages/hero_capabilities_specialty.svg',
                        'icon'        => 'Specialty Risk',
                        'button_text' => 'Learn More',
                        'button_url'  => '/capabilities/specialty'
                    ]
                ]
            ],
            [
                'key'   => 'purpose',
                'name'  => 'Our Purpose',
                'order' => 3,
                'contents' => [
                    'section_label' => 'Our Purpose',
                    'heading'       => 'We shape the future through our perspective, expertise and solutions',
                ],
                'items' => [
                    [
                        'title'       => 'Leading the Way in Transparency',
                        'description' => 'We operate with absolute transparency, providing clients with clear, unvarnished insight into policy terms, exclusions, and fee structures.',
                    ],
                    [
                        'title'       => 'Corporate Social Responsibility',
                        'description' => 'Supporting our local communities and aligning our business strategies with environmental and social sustainability targets.',
                    ],
                    [
                        'title'       => 'Our Culture',
                        'description' => 'Fostering a collaborative, inclusive, and high-performance workplace where every team member is empowered to excel.',
                    ]
                ]
            ],
            [
                'key'   => 'edge',
                'name'  => 'Our Edge',
                'order' => 4,
                'contents' => [
                    'section_label'   => 'Our Edge',
                    'heading'         => 'Exclusivities that place cri a notch above the competitors',
                    'button_text'     => 'Learn More',
                    'button_url'      => '/about-us',
                    'media_image'     => 'pages/edge_video_thumbnail.svg',
                    'media_video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                ],
                'items' => [
                    [
                        'title'       => 'Colossal Expertise & Skills',
                        'description' => 'Access to decades of deep insurance expertise, specialized risk advisory, and a global network of key insurers.',
                    ],
                    [
                        'title'       => 'Customer Satisfaction at the Core',
                        'description' => 'Dedicated client support teams and prompt claim management advocacy to protect your interests during losses.',
                    ]
                ]
            ],
            [
                'key'   => 'industries',
                'name'  => 'Industry Experience Matters',
                'order' => 5,
                'contents' => [
                    'section_label' => 'Our Industries',
                    'heading'       => 'Industry Experience Matters',
                    'description'   => 'We provide specialized risk advisory and tailored insurance solutions across diverse commercial sectors.',
                    'button_text'   => 'View All Industries',
                    'button_url'    => '/industries',
                ],
                'items' => [
                    [
                        'title' => 'Maritime & Logistics',
                        'image' => 'pages/industry_maritime.svg',
                    ],
                    [
                        'title' => 'Aviation & Aerospace',
                        'image' => 'pages/industry_aviation.svg',
                    ],
                    [
                        'title' => 'Energy & Power',
                        'image' => 'pages/industry_energy.svg',
                    ],
                    [
                        'title' => 'Construction & Engineering',
                        'image' => 'pages/industry_construction.svg',
                    ],
                    [
                        'title' => 'Technology & Cyber',
                        'image' => 'pages/industry_technology.svg',
                    ],
                    [
                        'title' => 'Commercial Real Estate',
                        'image' => 'pages/industry_real_estate.svg',
                    ]
                ]
            ],
            [
                'key'   => 'connect',
                'name'  => "Let's Connect",
                'order' => 6,
                'contents' => [
                    'section_label' => 'Contact Us',
                    'heading'       => 'Get in touch with our expert team',
                    'description'   => 'Contact our team today to learn how we can help your business make better risk and people decisions.',
                    'button_text'   => 'Contact Us',
                    'button_url'    => '/contact-us',
                ]
            ]
        ];

        // 4. Populate Sections & Repeatable Items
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

            // Seed repeatable items
            if (isset($secData['items'])) {
                // Delete old items first to support clean re-seeding
                $section->items()->delete();
                foreach ($secData['items'] as $index => $itemVal) {
                    $section->items()->create(array_merge($itemVal, [
                        'sort_order' => $index,
                        'status'     => true
                    ]));
                }
            }
        }
    }
}
