<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;

class CmsPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Page
        $page = Page::updateOrCreate(
            ['page_key' => 'about-us'],
            [
                'title'            => 'About Us',
                'slug'             => 'about-us',
                'status'           => 'active',
                'meta_title'       => 'About Crossroads Insurance Brokers (CRI)',
                'meta_description' => 'Crossroads Insurance Brokers delivers tailormade risk management and insurance advocacy solutions globally. Protect what matters to you.',
                'meta_keywords'    => 'insurance, risk management, brokers, business solutions',
                'canonical_url'    => 'http://localhost/pages/about-us',
                'schema_json'      => [
                    '@context' => 'https://schema.org',
                    '@type'    => 'AboutPage',
                    'name'     => 'About Us - Crossroads Insurance Brokers'
                ]
            ]
        );

        // 2. Predefined Sections
        $sections = [
            [
                'key'   => 'hero',
                'name'  => 'Hero Banner',
                'order' => 1,
                'contents' => [
                    'small_heading' => 'Our Story',
                    'main_heading'  => "cri is in the Business\nof Better Decisions",
                    'button_text'   => 'What We Do',
                    'button_url'    => '#panel-services',
                ]
            ],
            [
                'key'   => 'overview',
                'name'  => 'Company Overview',
                'order' => 2,
                'contents' => [
                    'section_label'     => 'Our Overview',
                    'heading'           => 'cri delivers end-to-end risk and insurance solutions designed to protect what matters.',
                    'description_left'  => 'What is pre-eminent risk and insurance consultancy? For us, it is more than navigating the current landscape. We believe in driving it forward, creating solutions that protect what matters. We deliver tailored strategies that empower our clients to make decisions with confidence.',
                    'description_right' => 'What is pre-eminent risk and insurance consultancy? For us, it is more than navigating the current landscape. We believe in driving it forward, creating solutions that protect what matters. We deliver tailored strategies that empower our clients to make decisions with confidence.',
                ]
            ],
            [
                'key'      => 'statistics',
                'name'     => 'Statistics',
                'order'    => 3,
                'contents' => [],
                'items'    => [
                    [
                        'title'       => '500+',
                        'subtitle'    => 'Professionals',
                        'description' => 'The number of risk and insurance professionals in our team.',
                    ],
                    [
                        'title'       => '15K',
                        'subtitle'    => 'Corporate Clients',
                        'description' => 'Over 15,000 corporate clients across many industries.',
                    ],
                    [
                        'title'       => '40+',
                        'subtitle'    => 'Offices',
                        'description' => 'Offices in India, UK, USA, UAE & beyond.',
                    ],
                    [
                        'title'       => '100+',
                        'subtitle'    => 'Claims Handled',
                        'description' => 'Millions of claims handled since inception.',
                    ]
                ]
            ],
            [
                'key'   => 'services',
                'name'  => 'What We Do',
                'order' => 4,
                'contents' => [
                    'section_label' => 'What We Do',
                    'heading'       => 'Insurance is done right at cri built on trust and expertise',
                    'description'   => 'We deliver dynamic risk and insurance solutions designed to protect your business. Our experts specialize in risk identification, assessment, mitigation, and transfer, ensuring you get the most effective coverages.',
                    'button_text'   => 'Explore Services',
                    'button_url'    => '/services',
                ],
                'items' => [
                    [
                        'title'       => 'Risk Advisory & Consulting',
                        'description' => 'We analyze potential risks, evaluate their impact on your business operations, and design risk mitigation strategies.',
                        'button_url'  => '/services/risk-advisory',
                        'button_text' => 'Learn More'
                    ],
                    [
                        'title'       => 'Corporate & Personal Insurance',
                        'description' => 'Tailored corporate packages and personal lines of insurance to cover property, liability, health, and more.',
                        'button_url'  => '/services/corporate-insurance',
                        'button_text' => 'Learn More'
                    ],
                    [
                        'title'       => 'Claims Advocacy & Management',
                        'description' => 'We manage complex claims from notification to settlement, ensuring fair and prompt payout.',
                        'button_url'  => '/services/claims-management',
                        'button_text' => 'Learn More'
                    ]
                ]
            ],
            [
                'key'   => 'impact_values',
                'name'  => 'Impact & Values',
                'order' => 5,
                'contents' => [
                    'impact_title'       => 'Our Impact',
                    'impact_description' => 'CRI is committed to creating positive change. We align our operations with sustainable practices, support local communities, and foster a diverse, inclusive workplace. Our impact is reflected in the trust we build and the value we deliver.',
                    'values_title'       => 'Our Values',
                    'values_description' => 'Our actions are guided by our core values. We operate with integrity, strive for excellence, and put our clients first. These values form the foundation of our culture and drive our success.',
                ],
                'items' => [
                    [
                        'title'    => 'Policy Journey',
                        'subtitle' => '01'
                    ],
                    [
                        'title'    => 'Expert Consultation',
                        'subtitle' => '02'
                    ],
                    [
                        'title'    => 'Happy Customers',
                        'subtitle' => '03'
                    ]
                ]
            ],
            [
                'key'   => 'leadership',
                'name'  => 'Leadership Team',
                'order' => 6,
                'contents' => [
                    'section_label' => 'Our Leadership',
                    'heading'       => 'Insurance is done right at cri built on trust and expertise',
                    'description'   => 'Our leadership team comprises seasoned industry professionals who steer the company towards strategic growth. They bring deep domain expertise, a passion for innovation, and a client-centric approach.',
                ],
                'items' => [
                    [
                        'title'      => 'Adi Koth',
                        'subtitle'   => 'Managing Director & Principal Officer',
                        'button_url' => 'https://linkedin.com'
                    ],
                    [
                        'title'      => 'Mani M Pillai',
                        'subtitle'   => 'Managing Director & Principal Officer',
                        'button_url' => 'https://linkedin.com'
                    ],
                    [
                        'title'      => 'Noel Shafi',
                        'subtitle'   => 'Managing Director & Principal Officer',
                        'button_url' => 'https://linkedin.com'
                    ],
                    [
                        'title'      => 'Sanjay Gehlot',
                        'subtitle'   => 'Managing Director & Principal Officer',
                        'button_url' => 'https://linkedin.com'
                    ],
                    [
                        'title'      => 'Rajeev Kohli',
                        'subtitle'   => 'Managing Director & Principal Officer',
                        'button_url' => 'https://linkedin.com'
                    ],
                    [
                        'title'      => 'Mithun Mitra',
                        'subtitle'   => 'Managing Director & Principal Officer',
                        'button_url' => 'https://linkedin.com'
                    ],
                    [
                        'title'      => 'Noel Shafi',
                        'subtitle'   => 'Managing Director & Principal Officer',
                        'button_url' => 'https://linkedin.com'
                    ],
                    [
                        'title'      => 'Noel Shafi',
                        'subtitle'   => 'Managing Director & Principal Officer',
                        'button_url' => 'https://linkedin.com'
                    ]
                ]
            ],
            [
                'key'   => 'leadership_message',
                'name'  => 'Leadership Message',
                'order' => 7,
                'contents' => [
                    'quote'              => 'Insurance has become a critical gating issue as markets cannot deliver the limits these projects require.',
                    'author_name'        => 'Mark Harris',
                    'author_designation' => 'CEO & Founder'
                ]
            ],
            [
                'key'      => 'resources',
                'name'     => 'More About Us',
                'order'    => 8,
                'contents' => [],
                'items'    => [
                    [
                        'title'       => 'Our Capabilities',
                        'subtitle'    => 'CAPABILITIES',
                        'description' => 'Explore our end-to-end capabilities in risk management, claims handling, and insurance placement.',
                        'button_url'  => '/capabilities'
                    ],
                    [
                        'title'       => 'Industries We Serve',
                        'subtitle'    => 'INDUSTRIES',
                        'description' => 'We provide specialized risk solutions across aviation, energy, marine, construction, technology, and more.',
                        'button_url'  => '/industries'
                    ],
                    [
                        'title'       => 'Latest Insights',
                        'subtitle'    => 'INSIGHTS',
                        'description' => 'Read our latest research papers, market updates, and thought leadership articles on risk and insurance trends.',
                        'button_url'  => '/insights'
                    ]
                ]
            ],
            [
                'key'   => 'cta',
                'name'  => 'Contact CTA',
                'order' => 9,
                'contents' => [
                    'section_label' => "Let's Connect",
                    'heading'       => 'Get in touch with our expert team',
                    'description'   => "Partner with CRI today and secure your business against tomorrow's uncertainties. Reach out for a consultation.",
                    'button_text'   => 'Contact Us',
                    'button_url'    => '/contact-us',
                ]
            ],
            [
                'key'      => 'faq',
                'name'     => 'FAQs',
                'order'    => 10,
                'contents' => []
            ]
        ];

        // 3. Populate Sections & Children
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
                            'title'    => $itemVal['title'],
                            'subtitle' => $itemVal['subtitle'] ?? null
                        ],
                        array_merge($itemVal, [
                            'sort_order' => $index,
                            'status'     => true
                        ])
                    );
                }
            }
        }

        // 4. Populate FAQs
        $faqs = [
            [
                'question' => 'What services does CRI offer?',
                'answer'   => 'CRI offers comprehensive risk management, corporate insurance consulting, reinsurance solutions, and complex claims advocacy.'
            ],
            [
                'question' => 'How do I start a consultation?',
                'answer'   => "You can click on the 'Contact Us' button and fill out the details. Our expert team will get in touch with you within 24 hours."
            ]
        ];

        foreach ($faqs as $index => $faqData) {
            Faq::updateOrCreate(
                [
                    'page_id'  => $page->id,
                    'question' => $faqData['question']
                ],
                [
                    'answer'     => $faqData['answer'],
                    'sort_order' => $index,
                    'status'     => true
                ]
            );
        }
    }
}
