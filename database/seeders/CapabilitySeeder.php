<?php

namespace Database\Seeders;

use App\Models\Capability;
use App\Models\Insight;
use App\Models\Partner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CapabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure public directories exist
        Storage::disk('public')->makeDirectory('capabilities');
        Storage::disk('public')->makeDirectory('partners');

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

        // Seed Partner logos (SVGs)
        $partnerData = [
            ['name' => 'Aetna', 'logo' => 'aetna.svg', 'bgColor' => '#7a2245', 'textColor' => '#ffffff'],
            ['name' => 'MetLife', 'logo' => 'metlife.svg', 'bgColor' => '#0090da', 'textColor' => '#ffffff'],
            ['name' => 'Allianz', 'logo' => 'allianz.svg', 'bgColor' => '#003789', 'textColor' => '#ffffff'],
            ['name' => 'Bupa', 'logo' => 'bupa.svg', 'bgColor' => '#0079c1', 'textColor' => '#ffffff'],
        ];

        $partnersList = [];
        foreach ($partnerData as $p) {
            $writeMockSvg('partners/' . $p['logo'], $p['name'], $p['bgColor'], $p['textColor'], 160, 60);
            $partnersList[] = Partner::updateOrCreate(
                ['name' => $p['name']],
                ['logo' => $p['logo']]
            );
        }

        // Seed Capability mock images (SVGs) for both Corporate and Personal covers
        $writeMockSvg('capabilities/hero_corporate.svg', 'Corporate Insurance Cover Hero', '#1e3a8a', '#ffffff', 1920, 600);
        $writeMockSvg('capabilities/featured_corporate.svg', 'Corporate Cover Details', '#3b82f6', '#ffffff', 600, 400);
        $writeMockSvg('capabilities/block_corporate.svg', 'Corporate Coverage Highlights', '#10b981', '#ffffff', 800, 600);
        $writeMockSvg('capabilities/og_corporate.svg', 'OG Corporate Insurance Cover', '#1e293b', '#38bdf8', 1200, 630);

        $writeMockSvg('capabilities/hero_personal.svg', 'Personal Insurance Cover Hero', '#0d5c3a', '#ffffff', 1920, 600);
        $writeMockSvg('capabilities/featured_personal.svg', 'Personal Cover Details', '#10b981', '#ffffff', 600, 400);
        $writeMockSvg('capabilities/block_personal.svg', 'Personal Coverage Highlights', '#059669', '#ffffff', 800, 600);
        $writeMockSvg('capabilities/og_personal.svg', 'OG Personal Insurance Cover', '#064e3b', '#34d399', 1200, 630);

        $writeMockSvg('capabilities/quote_bg.svg', 'CEO Message Background', '#0f172a', '#94a3b8', 1920, 400);

        // Define the full list of 45 capabilities
        $capabilitiesData = [
            // Corporate Covers
            [
                'slug' => 'group-health-insurance',
                'name' => 'Group Health Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Comprehensive healthcare coverage plans designed to protect your employee workforce and their families.',
            ],
            [
                'slug' => 'workmens-compensation-insurance',
                'name' => 'Workmen\'s Compensation Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Mandatory coverage protecting your business against liabilities from workplace injuries, accidents, and illnesses.',
            ],
            [
                'slug' => 'group-life-personal-accident-insurance',
                'name' => 'Group Life & Personal Accident Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Financial security and accident benefit coverage for your employees and their designated beneficiaries.',
            ],
            [
                'slug' => 'contractors-all-risks-insurance',
                'name' => 'Contractors\' All Risks Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Comprehensive protection for building and civil engineering works against physical damage and third-party claims.',
            ],
            [
                'slug' => 'erection-all-risks-insurance',
                'name' => 'Erection All Risks Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Specially designed cover for the erection, installation, and testing of plant machinery and steel structures.',
            ],
            [
                'slug' => 'contractors-plant-machinery-insurance',
                'name' => 'Contractors\' Plant & Machinery Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Coverage for proprietary or hired construction plant and machinery operating on project sites.',
            ],
            [
                'slug' => 'machinery-all-risks-insurance',
                'name' => 'Machinery All Risks Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'All risks insurance covering electrical and mechanical plant machinery against unforeseen loss or damage.',
            ],
            [
                'slug' => 'property-all-risks-insurance',
                'name' => 'Property All Risks Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'All-inclusive coverage for commercial properties, physical assets, and inventory against accidental damage.',
            ],
            [
                'slug' => 'business-interruption-fire-insurance',
                'name' => 'Business Interruption (Fire) Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Protection against loss of revenue, profit, and running expenses following property damage caused by fire.',
            ],
            [
                'slug' => 'public-liability-insurance',
                'name' => 'Public Liability Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Liability coverage against third-party bodily injury or property damage claims arising out of business operations.',
            ],
            [
                'slug' => 'money-insurance',
                'name' => 'Money Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Protects money, cash, cheques, and securities in transit or kept safe within business premises.',
            ],
            [
                'slug' => 'fidelity-guarantee-insurance',
                'name' => 'Fidelity Guarantee Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Coverage against direct pecuniary losses resulting from acts of fraud or dishonesty committed by employees.',
            ],
            [
                'slug' => 'commercial-general-liability-insurance',
                'name' => 'Commercial General Liability Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Broad-spectrum liability protection covering bodily injury, property damage, personal injury, and advertising liability.',
            ],
            [
                'slug' => 'goods-in-transit-insurance',
                'name' => 'Goods in Transit Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Covers loss or damage to commercial goods and merchandise while being transported by road, rail, or air.',
            ],
            [
                'slug' => 'professional-indemnity-insurance',
                'name' => 'Professional Indemnity Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Protects professionals against claims of negligence, errors, or omissions in their advisory and service duties.',
            ],
            [
                'slug' => 'machinery-breakdown-insurance',
                'name' => 'Machinery Breakdown Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Coverage against sudden and accidental physical damage to machinery due to mechanical or electrical failure.',
            ],
            [
                'slug' => 'business-interruption-machinery-breakdown-insurance',
                'name' => 'Business Interruption (Machinery Breakdown) Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Covers loss of profits and fixed expenses resulting from business interruption caused by machinery breakdown.',
            ],
            [
                'slug' => 'boiler-pressure-vessel-insurance',
                'name' => 'Boiler & Pressure Vessel Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Specific insurance protecting against damage to boilers and pressure vessels, plus surrounding property damage.',
            ],
            [
                'slug' => 'electronic-equipment-insurance',
                'name' => 'Electronic Equipment Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'All risks coverage for electronic hardware, computers, data storage, and sensitive medical equipment.',
            ],
            [
                'slug' => 'marine-open-cover',
                'name' => 'Marine Open Cover',
                'category' => 'corporate-cover',
                'short_description' => 'Continuous marine cargo insurance covering goods shipped internationally via sea or air transport.',
            ],
            [
                'slug' => 'credit-insurance',
                'name' => 'Credit Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Protects businesses against bad debts and unpaid invoices arising from buyer insolvency or default.',
            ],
            [
                'slug' => 'sabotage-terrorism-insurance',
                'name' => 'Sabotage & Terrorism Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Coverage for physical damage and business interruption caused by acts of sabotage and terrorism.',
            ],
            [
                'slug' => 'political-violence-insurance',
                'name' => 'Political Violence Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Broad property damage and interruption cover resulting from civil war, rebellion, riots, or revolution.',
            ],
            [
                'slug' => 'hauliers-liability-insurance',
                'name' => 'Hauliers\' Liability Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Protects logistics firms against liabilities for loss or damage to cargo carried under contract.',
            ],
            [
                'slug' => 'freight-forwarders-liability-insurance',
                'name' => 'Freight Forwarders\' Liability Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Tailored liability protection covering professional errors, cargo handling, and third-party claims for freight forwarders.',
            ],
            [
                'slug' => 'deterioration-of-stock-insurance',
                'name' => 'Deterioration of Stock Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Covers loss or deterioration of temperature-controlled stock due to breakdown of cold storage machinery.',
            ],
            [
                'slug' => 'jewelers-block-insurance',
                'name' => 'Jewelers\' Block Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'All-inclusive coverage for jewelry, precious metals, and loose stones against theft, damage, and transit risks.',
            ],
            [
                'slug' => 'bankers-blanket-bond',
                'name' => 'Bankers Blanket Bond',
                'category' => 'corporate-cover',
                'short_description' => 'Fidelity and crime package protecting financial institutions against employee dishonesty, fraud, and physical loss.',
            ],
            [
                'slug' => 'electronic-crime-insurance',
                'name' => 'Electronic Crime Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Protects businesses and institutions against computer fraud, funds transfer fraud, and electronic forgery.',
            ],
            [
                'slug' => 'cyber-risks-insurance',
                'name' => 'Cyber Risks Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Comprehensive protection covering data breach responses, digital extortion, network interruptions, and cyber liability.',
            ],
            [
                'slug' => 'directors-officers-liability-insurance',
                'name' => 'Directors & Officers Liability Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Protects directors and officers from personal losses arising out of wrongful acts in their management roles.',
            ],
            [
                'slug' => 'marine-hull-machinery-insurance',
                'name' => 'Marine Hull & Machinery Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Protects shipowners and operators against physical damage to the vessel hull, machinery, and equipment.',
            ],
            [
                'slug' => 'pleasure-craft-insurance',
                'name' => 'Pleasure Craft Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Specific insurance policy for private yachts, boats, and pleasure crafts covering hull damage and liability.',
            ],
            [
                'slug' => 'ship-repairers-liability-insurance',
                'name' => 'Ship Repairers\' Liability Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Liability insurance covering ship repair yards against damage to vessels and equipment under care.',
            ],
            [
                'slug' => 'key-man-insurance',
                'name' => 'Key Man Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Insurance policy compensating businesses for financial losses arising from the death or disability of vital employees.',
            ],
            [
                'slug' => 'critical-illness-insurance',
                'name' => 'Critical Illness Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Corporate critical illness plans providing lump-sum benefits to employees diagnosed with serious medical conditions.',
            ],
            [
                'slug' => 'aviation-insurance',
                'name' => 'Aviation Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Specific insurance coverage covering aircraft hull damage, passenger liability, and third-party operational liability.',
            ],
            [
                'slug' => 'business-travel-insurance',
                'name' => 'Business Travel Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Protects corporate employees travelling on business trip duties against medical crises, delays, and lost luggage.',
            ],
            [
                'slug' => 'motor-fleet-insurance',
                'name' => 'Motor Fleet Insurance',
                'category' => 'corporate-cover',
                'short_description' => 'Consolidated insurance policy covering all company-owned or leased commercial vehicles under a single program.',
            ],
            // Personal Covers
            [
                'slug' => 'motor-insurance',
                'name' => 'Motor Insurance',
                'category' => 'personal-cover',
                'short_description' => 'Comprehensive and third-party car insurance plans designed to protect your vehicle and yourself on the road.',
            ],
            [
                'slug' => 'medical-insurance',
                'name' => 'Medical Insurance',
                'category' => 'personal-cover',
                'short_description' => 'Individual and family health insurance plans providing extensive inpatient and outpatient medical care billing access.',
            ],
            [
                'slug' => 'home-insurance',
                'name' => 'Home Insurance',
                'category' => 'personal-cover',
                'short_description' => 'Protects your private residence, structural building, and home contents against theft, fire, and natural disasters.',
            ],
            [
                'slug' => 'accident-cover',
                'name' => 'Accident Cover',
                'category' => 'personal-cover',
                'short_description' => 'Personal accident insurance plans offering direct financial payout benefits for accidental death or permanent disability.',
            ],
            [
                'slug' => 'retirement-plans',
                'name' => 'Retirement Plans',
                'category' => 'personal-cover',
                'short_description' => 'Tailored long-term savings and pension structures designed to ensure financial independence after retirement.',
            ],
            [
                'slug' => 'property-insurance',
                'name' => 'Property Insurance',
                'category' => 'personal-cover',
                'short_description' => 'Covers private real estate holdings and landlord rental liabilities against unexpected physical damages.',
            ],
        ];

        // Clean up old obsolete capabilities
        $validSlugs = array_column($capabilitiesData, 'slug');
        Capability::whereNotIn('slug', $validSlugs)->delete();

        // Helpers to generate realistic nested contents
        $generateChallenges = function (string $name, string $category) {
            $isCorporate = $category === 'corporate-cover';
            return [
                [
                    'title' => 'Rising Premium Costs',
                    'description' => "Managing premium inflation for {$name} while keeping the quality of coverage intact is an ongoing pressure.",
                    'impact' => $isCorporate ? 'Budget pressures on company operational resources.' : 'Increased financial burden on family or personal budgets.',
                    'sort_order' => 1
                ],
                [
                    'title' => 'Complex Regulatory Compliance',
                    'description' => "Adhering to mandatory insurance guidelines and changing local authority mandates regarding {$name}.",
                    'impact' => $isCorporate ? 'Risk of regulatory non-compliance fines or operating delays.' : 'Risk of policy rejection or lack of legal compliance.',
                    'sort_order' => 2
                ],
                [
                    'title' => 'Navigating Claims & Exclusions',
                    'description' => "Comparing detailed benefits, exclusions, co-payments, and handling negotiations for claims under {$name}.",
                    'impact' => 'Delays in claim settlements and potential out-of-pocket expenses.',
                    'sort_order' => 3
                ]
            ];
        };

        $generateFeatures = function (string $name, string $category) {
            return [
                [
                    'title' => 'Tailored Plan Design',
                    'description' => "We analyze your risk profile to build a custom {$name} plan that optimizes cost and coverage.",
                    'sort_order' => 1
                ],
                [
                    'title' => 'Market Negotiation',
                    'description' => "Leveraging our strong relationships with leading insurers to secure the best rates and terms for {$name}.",
                    'sort_order' => 2
                ],
                [
                    'title' => 'End-to-End Claims Advocacy',
                    'description' => "Our team manages your claims from registration to final settlement, advocating for a fair and fast payout.",
                    'sort_order' => 3
                ]
            ];
        };

        $generateUseCases = function (string $name, string $category) {
            if ($category === 'corporate-cover') {
                return [
                    [
                        'title' => 'Small & Medium Enterprises (SMEs)',
                        'sort_order' => 1,
                        'items' => [
                            [
                                'title' => 'Budget Optimization',
                                'description' => "Tailored, cost-effective {$name} options with essential cover limits to prevent premium inflation.",
                                'sort_order' => 1
                            ],
                            [
                                'title' => 'Simplified Setup',
                                'description' => 'Zero administrative load with streamlined digital onboarding and dedicated customer support.',
                                'sort_order' => 2
                            ]
                        ]
                    ],
                    [
                        'title' => 'Mid-Market Companies',
                        'sort_order' => 2,
                        'items' => [
                            [
                                'title' => 'Custom Limit Allocation',
                                'description' => "Customizing coverage levels, sub-limits, and extensions according to key staff categories.",
                                'sort_order' => 1
                            ],
                            [
                                'title' => 'Utilization Review',
                                'description' => 'Periodic reporting of claims and loss ratios to actively manage future renewal costs.',
                                'sort_order' => 2
                            ]
                        ]
                    ],
                    [
                        'title' => 'Large Multi-National Corporates',
                        'sort_order' => 3,
                        'items' => [
                            [
                                'title' => 'Risk Consolidation',
                                'description' => "Consolidating multiple localized {$name} programs under a single global master policy.",
                                'sort_order' => 1
                            ],
                            [
                                'title' => 'Alternative Risk Transfer',
                                'description' => 'Exploring deductible structures and stop-loss layers for optimal corporate cash flow.',
                                'sort_order' => 2
                            ]
                        ]
                    ]
                ];
            } else {
                return [
                    [
                        'title' => 'Individual Plans',
                        'sort_order' => 1,
                        'items' => [
                            [
                                'title' => 'Flexible Deductibles',
                                'description' => "Choose policy deductibles that fit your personal pocket while securing essential protection.",
                                'sort_order' => 1
                            ],
                            [
                                'title' => 'Quick Digital Policy Issuance',
                                'description' => 'Instant online quotes, digital submissions, and immediate policy copy delivery.',
                                'sort_order' => 2
                            ]
                        ]
                    ],
                    [
                        'title' => 'Family Packages',
                        'sort_order' => 2,
                        'items' => [
                            [
                                'title' => 'Consolidated Billing',
                                'description' => 'A single renewal cycle and simplified administration for all family members.',
                                'sort_order' => 1
                            ],
                            [
                                'title' => 'Comprehensive Household Cover',
                                'description' => "Ensures uniform high-standard healthcare or asset protection for your spouse and children.",
                                'sort_order' => 2
                            ]
                        ]
                    ],
                    [
                        'title' => 'VIP / High Net Worth Options',
                        'sort_order' => 3,
                        'items' => [
                            [
                                'title' => 'Worldwide Geographical Limits',
                                'description' => "Extend your {$name} protection globally with premier direct settlement hospital/repairer access.",
                                'sort_order' => 1
                            ],
                            [
                                'title' => 'Enhanced Limits & Benefits',
                                'description' => 'No sub-limits on critical categories and access to dedicated personal advisors.',
                                'sort_order' => 2
                            ]
                        ]
                    ]
                ];
            }
        };

        $generateBenefits = function (string $name, string $category) {
            $isCorporate = $category === 'corporate-cover';
            return [
                [
                    'type' => 'why_choose_us',
                    'title' => 'Deep Market Placement Power',
                    'description' => "Direct access to local and international insurers to secure favorable terms for {$name}.",
                    'sort_order' => 1
                ],
                [
                    'type' => 'why_choose_us',
                    'title' => 'Dedicated Advisory Team',
                    'description' => 'Experienced risk consultants specializing in custom insurance placements.',
                    'sort_order' => 2
                ],
                [
                    'type' => 'why_choose_us',
                    'title' => 'Fast Claims Assistance',
                    'description' => 'A structured claims management team acting solely on your behalf for prompt payouts.',
                    'sort_order' => 3
                ],
                [
                    'type' => 'business_impact',
                    'title' => $isCorporate ? 'Reduced Administrative Overhead' : 'Peace of Mind',
                    'description' => $isCorporate 
                        ? 'Our specialized service handles onboarding, card endorsement, and regular queries, freeing up HR.'
                        : 'Secure your financial future and protect your loved ones from sudden large out-of-pocket events.',
                    'sort_order' => 1
                ],
                [
                    'type' => 'business_impact',
                    'title' => $isCorporate ? 'Renewal Premium Stability' : 'Optimal Cost Management',
                    'description' => $isCorporate 
                        ? 'Claims engineering and premium structuring support help manage renewal price escalation.'
                        : 'Flexible premium structures ensure you get the absolute best cover value for your budget.',
                    'sort_order' => 2
                ]
            ];
        };

        $generateFaqs = function (string $name, string $category) {
            return [
                [
                    'question' => "What is the primary benefit of {$name}?",
                    'answer' => "{$name} provides financial indemnity and peace of mind by transferring risks from you or your business to leading insurers, safeguarding your operations and personal assets.",
                    'sort_order' => 1
                ],
                [
                    'question' => "Is {$name} mandatory in the UAE?",
                    'answer' => "Certain covers are mandated by government regulations (e.g. workmen's compensation, health cover for employees, third-party motor), while others are highly recommended operational or personal risk transfers.",
                    'sort_order' => 2
                ],
                [
                    'question' => "How do I file a claim under {$name}?",
                    'answer' => "You can submit claim receipts or notification documents directly through our client support channels. Our dedicated claims advocacy team will handle negotiations with the insurer to ensure a fast settlement.",
                    'sort_order' => 3
                ]
            ];
        };

        // Static process steps
        $processSteps = [
            [
                'icon'        => 'fas fa-search',
                'title'       => 'Assess exposure and needs',
                'description' => 'We analyze your risk profiles, historical claim records, and requirements to define goals.',
                'sort_order'  => 1
            ],
            [
                'icon'        => 'fas fa-pencil-ruler',
                'title'       => 'Design custom solutions',
                'description' => 'We structure the policy terms, co-shares, limits, and deductible options tailored to your budget.',
                'sort_order'  => 2
            ],
            [
                'icon'        => 'fas fa-handshake',
                'title'       => 'Negotiate and place coverage',
                'description' => 'We conduct a comparative market tender across top-rated insurers to secure the best pricing.',
                'sort_order'  => 3
            ],
            [
                'icon'        => 'fas fa-chart-line',
                'title'       => 'Monitor and advocate',
                'description' => 'We coordinate day-to-day administration and provide strong advocate support during complex claims.',
                'sort_order'  => 4
            ]
        ];

        // Seed each capability in the list
        foreach ($capabilitiesData as $index => $cData) {
            $isCorporate = $cData['category'] === 'corporate-cover';
            $suffix = $isCorporate ? 'corporate' : 'personal';

            $capability = Capability::updateOrCreate(
                ['slug' => $cData['slug']],
                [
                    'name'              => $cData['name'],
                    'short_description' => $cData['short_description'],
                    'overview'          => "<p>Protecting your assets, liabilities, and people is critical to success. Our comprehensive {$cData['name']} programs are designed to deliver superior coverage, optimal cost efficiency, and simplified administration.</p>",
                    'hero_title'        => "{$cData['name']} Solutions",
                    'hero_subtitle'     => 'Tailored plans that protect your budget and secure what matters.',
                    'hero_image'        => "hero_{$suffix}.svg",
                    'featured_image'    => "featured_{$suffix}.svg",
                    
                    // SEO fields
                    'seo_title'         => "{$cData['name']} Solutions | CRI Insurance Services",
                    'seo_description'   => "Get tailored {$cData['name']} plans designed for your specific needs. Learn more about coverage highlights, challenges, and solutions.",
                    'seo_keywords'      => strtolower($cData['name']) . ", risk management, cri, insurance brokers, coverage",
                    'canonical_url'     => "https://crisecure.com/ae-en/{$cData['category']}/{$cData['slug']}",
                    'og_image'          => "og_{$suffix}.svg",
                    'schema_json'       => [
                        '@context' => 'https://schema.org',
                        '@type' => 'Service',
                        'name' => $cData['name'],
                        'description' => $cData['short_description'],
                        'provider' => [
                            '@type' => 'InsuranceAgency',
                            'name' => 'Cri Insurance Services'
                        ]
                    ],

                    'status'            => true,
                    'show_in_frontend'  => true,
                    'sort_order'        => $index + 1
                ]
            );

            // 1. Sync Challenges
            $capability->challenges()->delete();
            foreach ($generateChallenges($cData['name'], $cData['category']) as $challenge) {
                $capability->challenges()->create(array_merge($challenge, ['status' => true]));
            }

            // 2. Sync Features
            $capability->features()->delete();
            foreach ($generateFeatures($cData['name'], $cData['category']) as $feature) {
                $capability->features()->create(array_merge($feature, ['status' => true]));
            }

            // 3. Sync Use Cases
            $capability->useCases()->delete();
            foreach ($generateUseCases($cData['name'], $cData['category']) as $ucData) {
                $useCase = $capability->useCases()->create([
                    'title'      => $ucData['title'],
                    'sort_order' => $ucData['sort_order']
                ]);

                foreach ($ucData['items'] as $item) {
                    $useCase->items()->create($item);
                }
            }

            // 4. Sync Process Steps
            $capability->processSteps()->delete();
            foreach ($processSteps as $step) {
                $capability->processSteps()->create($step);
            }

            // 5. Sync Benefits
            $capability->benefits()->delete();
            foreach ($generateBenefits($cData['name'], $cData['category']) as $benefit) {
                $capability->benefits()->create($benefit);
            }

            // 6. Sync Content Blocks
            $capability->contentBlocks()->delete();
            $capability->contentBlocks()->create([
                'section_key' => 'coverage_highlights',
                'title'       => 'Network & Cover Inclusions',
                'content'     => "<p>We maintain active relationships with top-tier insurance groups worldwide. This ensures our clients enjoy comprehensive network coverage, premium pricing points, and priority claims settlements for {$cData['name']}. Our advisors walk you through global options, local regulatory requirements, and policy inclusions.</p>",
                'image'       => "block_{$suffix}.svg",
                'sort_order'  => 1
            ]);

            // 7. Sync Quote
            $capability->quote()->delete();
            $capability->quote()->create([
                'quote'            => "Insurance is not about a contract; it is about a relationship built on trust, integrity and security.",
                'author_name'      => 'Adi Koth',
                'designation'      => 'Managing Director, CRI',
                'background_image' => 'quote_bg.svg'
            ]);

            // 8. Sync FAQs
            $capability->faqs()->delete();
            foreach ($generateFaqs($cData['name'], $cData['category']) as $faq) {
                $capability->faqs()->create(array_merge($faq, ['status' => true]));
            }

            // 9. Sync Partners
            $partnersWithSort = [];
            foreach ($partnersList as $pIndex => $partner) {
                $partnersWithSort[$partner->id] = ['sort_order' => $pIndex + 1];
            }
            $capability->partners()->sync($partnersWithSort);

            // 10. Link Related Insights (Limit to 4 insights)
            $insightIds = Insight::published()->limit(4)->pluck('id')->toArray();
            $insightsWithSort = [];
            foreach ($insightIds as $insIndex => $id) {
                $insightsWithSort[$id] = ['sort_order' => $insIndex + 1];
            }
            $capability->insights()->sync($insightsWithSort);
        }
    }
}
