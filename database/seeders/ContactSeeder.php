<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\ContactInquiryType;
use App\Models\ContactJobTitle;
use App\Models\ContactIndustry;
use App\Models\ContactRevenueRange;
use App\Models\ContactEmployeeRange;
use App\Models\ContactCountry;
use App\Models\ContactResource;
use App\Models\ContactInformation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create mock files in public storage
        Storage::disk('public')->makeDirectory('contact');
        Storage::disk('public')->put('contact/hero_bg.jpg', 'Fake Hero Background Content');
        Storage::disk('public')->put('contact/card1.jpg', 'Fake Card 1 Content');
        Storage::disk('public')->put('contact/card2.jpg', 'Fake Card 2 Content');
        Storage::disk('public')->put('contact/card3.jpg', 'Fake Card 3 Content');

        // 2. Create Contact Us CMS Page
        $page = Page::updateOrCreate(
            ['page_key' => 'contact-us'],
            [
                'title'            => 'Contact Us',
                'slug'             => 'contact-us',
                'status'           => 'active',
                'meta_title'       => 'Contact Crossroads Insurance Brokers (CRI)',
                'meta_description' => 'Get in touch with Crossroads Insurance Brokers. Contact our offices globally for bespoke risk management and insurance advocacy.',
                'meta_keywords'    => 'contact, insurance broker, offices, inquiry, support',
                'canonical_url'    => 'http://localhost/pages/contact-us',
                'schema_json'      => [
                    '@context' => 'https://schema.org',
                    '@type'    => 'ContactPage',
                    'name'     => 'Contact Us - Crossroads Insurance Brokers'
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
                    'hero_title'            => 'Get in Touch',
                    'hero_subtitle'         => 'We would love to hear from you. Reach out to our team of experts.',
                    'hero_background_image' => 'contact/hero_bg.jpg',
                ]
            ],
            [
                'key'   => 'cta',
                'name'  => 'Contact CTA',
                'order' => 2,
                'contents' => [
                    'section_label' => "Let's Connect",
                    'title'         => "Let's Build Something Together",
                    'description'   => 'Reach out today to discuss how we can protect your business.',
                    'button_text'   => 'Start a Conversation',
                    'button_url'    => '#contact-form',
                ]
            ],
            [
                'key'      => 'more_about_cri',
                'name'     => 'More About CRI Cards',
                'order'    => 3,
                'contents' => [],
                'items' => [
                    [
                        'title'       => 'Our Capabilities',
                        'description' => 'Learn about our risk advisory and insurance advocacy.',
                        'image'       => 'contact/card1.jpg',
                        'button_text' => 'Explore Capabilities',
                        'button_url'  => '/capabilities'
                    ],
                    [
                        'title'       => 'Industries We Serve',
                        'description' => 'Discover how we design sector-specific solutions.',
                        'image'       => 'contact/card2.jpg',
                        'button_text' => 'View Industries',
                        'button_url'  => '/industries'
                    ],
                    [
                        'title'       => 'Latest Insights',
                        'description' => 'Read analysis and market trends from our experts.',
                        'image'       => 'contact/card3.jpg',
                        'button_text' => 'Browse Insights',
                        'button_url'  => '/insights'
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

        // 5. Seed Inquiry Types
        $inquiryTypes = [
            ['title' => 'General Inquiry', 'sort_order' => 1, 'status' => true],
            ['title' => 'Request a Quote', 'sort_order' => 2, 'status' => true],
            ['title' => 'Partnership Opportunities', 'sort_order' => 3, 'status' => true],
            ['title' => 'Media & PR', 'sort_order' => 4, 'status' => true],
            ['title' => 'Customer Support', 'sort_order' => 5, 'status' => true],
        ];
        foreach ($inquiryTypes as $it) {
            ContactInquiryType::create($it);
        }

        // 6. Seed Job Titles
        $jobTitles = [
            ['title' => 'C-Level / Executive', 'sort_order' => 1, 'status' => true],
            ['title' => 'VP / Director', 'sort_order' => 2, 'status' => true],
            ['title' => 'Manager', 'sort_order' => 3, 'status' => true],
            ['title' => 'Specialist / Analyst', 'sort_order' => 4, 'status' => true],
            ['title' => 'Consultant', 'sort_order' => 5, 'status' => true],
            ['title' => 'Other', 'sort_order' => 6, 'status' => true],
        ];
        foreach ($jobTitles as $jt) {
            ContactJobTitle::create($jt);
        }

        // 7. Seed Industries
        $industries = [
            ['name' => 'Technology & Software', 'sort_order' => 1, 'status' => true],
            ['name' => 'Financial Services', 'sort_order' => 2, 'status' => true],
            ['name' => 'Healthcare & Pharma', 'sort_order' => 3, 'status' => true],
            ['name' => 'Manufacturing & Logistics', 'sort_order' => 4, 'status' => true],
            ['name' => 'Retail & E-commerce', 'sort_order' => 5, 'status' => true],
            ['name' => 'Other', 'sort_order' => 6, 'status' => true],
        ];
        foreach ($industries as $ind) {
            ContactIndustry::create($ind);
        }

        // 8. Seed Revenue Ranges
        $revenueRanges = [
            ['name' => 'Less than $1 Million', 'sort_order' => 1, 'status' => true],
            ['name' => '$1 Million - $10 Million', 'sort_order' => 2, 'status' => true],
            ['name' => '$10 Million - $50 Million', 'sort_order' => 3, 'status' => true],
            ['name' => '$50 Million - $100 Million', 'sort_order' => 4, 'status' => true],
            ['name' => 'More than $100 Million', 'sort_order' => 5, 'status' => true],
        ];
        foreach ($revenueRanges as $rr) {
            ContactRevenueRange::create($rr);
        }

        // 9. Seed Employee Ranges
        $employeeRanges = [
            ['name' => '1 - 10 employees', 'sort_order' => 1, 'status' => true],
            ['name' => '11 - 50 employees', 'sort_order' => 2, 'status' => true],
            ['name' => '51 - 200 employees', 'sort_order' => 3, 'status' => true],
            ['name' => '201 - 500 employees', 'sort_order' => 4, 'status' => true],
            ['name' => '501+ employees', 'sort_order' => 5, 'status' => true],
        ];
        foreach ($employeeRanges as $er) {
            ContactEmployeeRange::create($er);
        }

        // 10. Seed Countries
        $countries = [
            ['name' => 'United Arab Emirates', 'phone_code' => '+971', 'sort_order' => 1, 'status' => true],
            ['name' => 'United Kingdom', 'phone_code' => '+44', 'sort_order' => 2, 'status' => true],
            ['name' => 'United States', 'phone_code' => '+1', 'sort_order' => 3, 'status' => true],
            ['name' => 'India', 'phone_code' => '+91', 'sort_order' => 4, 'status' => true],
            ['name' => 'Saudi Arabia', 'phone_code' => '+966', 'sort_order' => 5, 'status' => true],
        ];
        foreach ($countries as $c) {
            ContactCountry::create($c);
        }

        // 11. Seed Sidebar Resources
        $resources = [
            [
                'title'       => 'CRI Corporate Brochure 2026',
                'description' => 'A comprehensive overview of our risk management services, industry focus, and global advisory footprints.',
                'button_text' => 'Download Brochure',
                'button_url'  => '/storage/resources/cri_brochure_2026.pdf',
                'sort_order'  => 1,
                'status'      => true,
            ],
            [
                'title'       => 'Risk Assessment Checklist',
                'description' => 'Identify potential operational and asset vulnerabilities in your business using our self-guided check sheet.',
                'button_text' => 'Get Checklist',
                'button_url'  => '/storage/resources/risk_checklist.pdf',
                'sort_order'  => 2,
                'status'      => true,
            ]
        ];
        foreach ($resources as $res) {
            ContactResource::create($res);
        }

        // 12. Seed Contact Informations
        ContactInformation::create([
            'office_name'     => 'Dubai Headquarters',
            'office_address'  => 'CRI Group, Level 15, Marina Plaza, Dubai Marina, Dubai, United Arab Emirates',
            'phone_number'    => '+971 4 123 4567',
            'email_address'   => 'info@cri-insurance.com',
            'whatsapp_number' => '+971 50 123 4567',
            'support_email'   => 'support@cri-insurance.com',
            'map_url'         => 'https://maps.google.com/?q=Marina+Plaza+Dubai',
            'sort_order'      => 1,
            'status'          => true,
        ]);

        ContactInformation::create([
            'office_name'     => 'London Branch',
            'office_address'  => 'CRI Group, 20 Broadgate, London, EC2M 2QS, United Kingdom',
            'phone_number'    => '+44 20 7123 4567',
            'email_address'   => 'london@cri-insurance.com',
            'whatsapp_number' => null,
            'support_email'   => 'support.uk@cri-insurance.com',
            'map_url'         => 'https://maps.google.com/?q=Broadgate+London',
            'sort_order'      => 2,
            'status'          => false,
        ]);
    }
}
