<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Insight;
use App\Models\InsightCategory;
use App\Models\InsightRole;
use App\Models\InsightIndustry;
use App\Models\InsightTag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InsightSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $adminId = $admin ? $admin->id : 1;

        // 1. Seed Categories
        $categoriesData = [
            ['name' => 'Trade', 'description' => 'Global trade regulations, logistics, supply chain management, and risk management.', 'sort_order' => 1, 'is_featured' => true],
            ['name' => 'Technology', 'description' => 'Innovations in AI, software-defined risks, cybersecurity, and technological shifts.', 'sort_order' => 2, 'is_featured' => true],
            ['name' => 'Weather', 'description' => 'Climate change impacts, severe weather planning, and environmental risks.', 'sort_order' => 3, 'is_featured' => false],
            ['name' => 'Workforce', 'description' => 'HR trends, employee well-being, workplace safety, and talent retention.', 'sort_order' => 4, 'is_featured' => false],
            ['name' => 'Risk Management', 'description' => 'Enterprise risk assessment, mitigation plans, compliance, and auditing.', 'sort_order' => 5, 'is_featured' => true],
            ['name' => 'Insurance', 'description' => 'Corporate underwriting, premium trends, claim processing, and coverage strategies.', 'sort_order' => 6, 'is_featured' => true],
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[] = InsightCategory::updateOrCreate(
                ['slug' => Str::slug($c['name'])],
                [
                    'name' => $c['name'],
                    'description' => $c['description'],
                    'sort_order' => $c['sort_order'],
                    'is_featured' => $c['is_featured'],
                    'status' => true
                ]
            );
        }

        // 2. Seed Roles
        $rolesData = ['Investor', 'Client', 'Manager', 'Broker', 'Underwriter'];
        $roles = [];
        foreach ($rolesData as $r) {
            $roles[] = InsightRole::updateOrCreate(
                ['name' => $r],
                ['status' => true]
            );
        }

        // 3. Seed Industries
        $industriesList = [
            ['name' => 'Construction', 'slug' => 'construction', 'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Aviation', 'slug' => 'aviation', 'image' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Automotive', 'slug' => 'automotive', 'image' => 'https://images.unsplash.com/photo-1486006920555-c77dce18193b?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Travel', 'slug' => 'travel', 'image' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'IT', 'slug' => 'it', 'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Petroleum', 'slug' => 'petroleum', 'image' => 'https://images.unsplash.com/photo-1518745994464-bf67694f4a30?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Hospitality', 'slug' => 'hospitality', 'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Financial Institutions', 'slug' => 'financial-institutions', 'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Freight', 'slug' => 'freight', 'image' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Education', 'slug' => 'education', 'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Marine', 'slug' => 'marine', 'image' => 'https://images.unsplash.com/photo-1507682531662-421b17a471c1?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Real Estate', 'slug' => 'real-estate', 'image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Retail & Warehouse', 'slug' => 'retail-warehouse', 'image' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Transportation', 'slug' => 'transportation', 'image' => 'https://images.unsplash.com/photo-1519003722824-192d992a6058?auto=format&fit=crop&w=800&q=80'],
        ];

        // Delete old obsolete industries
        $validSlugs = array_column($industriesList, 'slug');
        InsightIndustry::whereNotIn('slug', $validSlugs)->delete();

        // Helper to generate realistic industry structures
        $generateIndustryDetails = function (array $ind, int $index) {
            $name = $ind['name'];
            $image = $ind['image'];
            return [
                'name' => $name,
                'slug' => $ind['slug'],
                'description' => "Risk assessment guidelines, compliance standards, and market placement trends in the {$name} sector.",
                'short_description' => "A brief overview of risk mitigation, compliance, and insurance trends in the {$name} sector.",
                'sort_order' => $index + 1,
                'challenges' => [
                    [
                        'number' => '01',
                        'title' => 'Regulatory & Safety Compliance',
                        'description' => "Adhering to shifting local guidelines and safety standards in the {$name} sector requires rigorous oversight.",
                        'impact' => 'High risk of operational closures and compliance penalty structures.'
                    ],
                    [
                        'number' => '02',
                        'title' => 'Supply Chain & Cost Volatility',
                        'description' => "Fluctuating raw material values and distribution disruptions heavily impact project timelines.",
                        'impact' => 'Immediate budget overruns and contracted penalty exposures.'
                    ],
                    [
                        'number' => '03',
                        'title' => 'Liability & Cyber Vulnerabilities',
                        'description' => "Managing operational liability exposures and growing cyber threats to physical and data infrastructure.",
                        'impact' => 'Substantial financial damage and reputational trust issues.'
                    ]
                ],
                'insights_banner' => [
                    'category' => '2026 Sector Analysis',
                    'title' => "Deep Dive on {$name} Resilience",
                    'description' => "Our quantitative risk advisory models analyze structural safety parameters, supply chain networks, and compliance protocols for {$name}.",
                    'featured_image' => $image,
                    'stats' => [
                        ['value' => '850M', 'label' => 'Assets Insured'],
                        ['value' => '98.7%', 'label' => 'Settlement Rate'],
                        ['value' => '04', 'label' => 'Regional Hubs']
                    ]
                ],
                'solutions' => [
                    'title' => 'How Cri Can Help?',
                    'subtitle' => 'Cri delivers end-to-end risk and insurance solutions designed to protect what matters.',
                    'tabs' => [
                        [
                            'title' => 'Risk Analytics',
                            'heading' => "{$name} Risk Engineering",
                            'description_left' => "We analyze historical loss data and model sector exposures to design targeted risk containment plans for {$name} operations.",
                            'description_right' => "Through predictive threat analytics, our specialist teams identify hidden exposures and optimize premium placements."
                        ],
                        [
                            'title' => 'Crisis Management',
                            'heading' => 'Incident Containment Protocols',
                            'description_left' => "We design rapid-response containment programs that secure operational assets and support key staff during unforeseen events.",
                            'description_right' => "Our claims advocates handle infrastructure loss assessments to guarantee prompt and fair payouts."
                        ],
                        [
                            'title' => 'Risk Management',
                            'heading' => 'Operational Risk Advisory',
                            'description_left' => "We review safety guidelines and operational protocols to minimize professional negligence exposures.",
                            'description_right' => "We advise executive boards on compliance governance to ensure complete alignment with state mandates."
                        ]
                    ]
                ],
                'leadership_message' => [
                    'quote' => "Securing {$name} is about more than asset coverage; it is about building the foundation of tomorrow's resilient economy.",
                    'author_name' => 'Adi Koth',
                    'author_designation' => "Director of {$name} Advisory, CRI",
                    'background_image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=2000&q=80'
                ]
            ];
        };

        $industries = [];
        foreach ($industriesList as $index => $iData) {
            $i = $generateIndustryDetails($iData, $index);
            $industries[] = InsightIndustry::updateOrCreate(
                ['slug' => $i['slug']],
                [
                    'name' => $i['name'],
                    'description' => $i['description'],
                    'short_description' => $i['short_description'],
                    'sort_order' => $i['sort_order'],
                    'challenges' => $i['challenges'],
                    'insights_banner' => $i['insights_banner'],
                    'solutions' => $i['solutions'],
                    'leadership_message' => $i['leadership_message'],
                    'meta_title' => "{$i['name']} Risk Advisory & Insurance Solutions",
                    'meta_description' => "Learn about structural risks, challenges, and custom corporate insurance solutions in the {$i['name']} industry.",
                    'status' => true
                ]
            );
        }

        // 4. Seed Tags
        $tagsData = ['Compliance', 'Cybersecurity', 'Safety', 'Supply Chain', 'Global Economy', 'AI & Automation', 'Climate Risk'];
        $tags = [];
        foreach ($tagsData as $t) {
            $tags[] = InsightTag::updateOrCreate(
                ['slug' => Str::slug($t)],
                [
                    'name' => $t,
                    'status' => true
                ]
            );
        }

        // 5. Seed Insights (Mapped to the new 14 industries)
        $insightsData = [
            [
                'title' => 'Navigating Global Trade and Supply Chain Risks in 2026',
                'excerpt' => 'An in-depth analysis of current maritime choke points, tariff shifts, and actionable containment strategies for global logistics providers.',
                'content' => '<h3>Introduction</h3><p>Global supply chains are experiencing unprecedented disruptions due to geopolitical tensions, shifts in trade policies, and unexpected climate anomalies. Organizations must rethink their single-source dependency patterns and move towards decentralized hubs.</p><h3>Key Findings</h3><ul><li>Tariff fluctuations account for a 15% increase in baseline warehousing costs.</li><li>Route alterations around key canals add up to 12 days to transit times.</li></ul><p>By implementing real-time tracking systems and leveraging regional trade agreements, logistics managers can hedge against sudden regulatory blocks.</p>',
                'content_type' => 'Whitepaper',
                'reading_time' => '12 min read',
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'cats' => ['Trade', 'Risk Management'],
                'ind' => ['Freight', 'Retail & Warehouse'],
                'rol' => ['Manager', 'Client'],
                'tgs' => ['Global Economy', 'Supply Chain', 'Compliance']
            ],
            [
                'title' => 'AI-Driven Underwriting: The Future of Corporate Insurance',
                'excerpt' => 'Discover how machine learning algorithms are reshaping risk profile assessments and enabling dynamic, usage-based premiums.',
                'content' => '<p>Traditional underwriting relies on backward-looking actuarial tables. The rise of machine learning allows carriers to ingest real-time operational data, generating highly customized premium rates.</p><p>While this increases accuracy, it raises compliance questions regarding data privacy and transparency of risk scoring algorithms.</p>',
                'content_type' => 'Article',
                'reading_time' => '6 min read',
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'cats' => ['Technology', 'Insurance'],
                'ind' => ['Financial Institutions'],
                'rol' => ['Investor', 'Broker', 'Underwriter'],
                'tgs' => ['AI & Automation', 'Compliance']
            ],
            [
                'title' => 'Preparing Your Workforce for the Green Energy Transition',
                'excerpt' => 'As heavy industries pivot to low-carbon operations, retraining employees in safety protocols is crucial. Here is how leading firms are handling the shift.',
                'content' => '<p>Up-skilling the energy workforce is not just about engineering; it is a fundamental safety challenge. New hydrogen and solar arrays require unique containment and high-voltage safety practices.</p><p>We interview chief safety officers to outline a structured three-phase education curriculum.</p>',
                'content_type' => 'Podcast',
                'reading_time' => '18 min play',
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subDays(10),
                'cats' => ['Workforce', 'Risk Management'],
                'ind' => ['Petroleum', 'Construction'],
                'rol' => ['Manager'],
                'tgs' => ['Safety', 'Climate Risk']
            ],
            [
                'title' => 'Severe Weather Contingency Planning: A Case Study in Retail Resilience',
                'excerpt' => 'A detailed review of how a national retail chain mitigated losses during the severe winter storms of 2025 using predictive weather routing.',
                'content' => '<p>Predictive analytics allows multi-state grocery and department networks to redirect inventory prior to blizzard landfalls. This case study details the software stack and cold-chain redundancies deployed.</p>',
                'content_type' => 'Case Study',
                'reading_time' => '10 min read',
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subDays(15),
                'cats' => ['Weather', 'Trade'],
                'ind' => ['Retail & Warehouse', 'Freight'],
                'rol' => ['Manager', 'Client'],
                'tgs' => ['Climate Risk', 'Supply Chain']
            ],
            [
                'title' => 'Cybersecurity Standards Update: Preparing for New Regulations',
                'excerpt' => 'New international data protection acts take effect next quarter. Understand the immediate audit requirements for board directors.',
                'content' => '<p>Non-compliance with the updated international data frameworks could trigger penalties up to 4% of global turnover. Our cyber risk advisory team breaks down the mandatory penetration tests and reporting windows.</p>',
                'content_type' => 'Report',
                'reading_time' => '8 min read',
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subDays(20),
                'cats' => ['Technology', 'Risk Management'],
                'ind' => ['Financial Institutions', 'IT'],
                'rol' => ['Investor', 'Manager'],
                'tgs' => ['Cybersecurity', 'Compliance']
            ],
            [
                'title' => 'Drafting a Modern Enterprise Risk Management Framework',
                'excerpt' => 'Internal draft outline covering the primary indicators and alert levels for emerging operational threats.',
                'content' => '<p>This is a working document. Final draft will be circulated to internal stakeholders once board review is complete.</p>',
                'content_type' => 'Article',
                'reading_time' => '4 min read',
                'is_featured' => false,
                'status' => 'draft',
                'published_at' => null,
                'cats' => ['Risk Management'],
                'ind' => ['Financial Institutions'],
                'rol' => ['Manager'],
                'tgs' => ['Compliance']
            ],
            [
                'title' => 'CRI Expands Risk Advisory Operations Across Southeast Asia in 2026',
                'excerpt' => 'CRI announces new physical offices in Singapore and Jakarta to support growing corporate risk management demand in APAC.',
                'content' => '<p>Corporate Risk Advisory (CRI) has officially announced the opening of two brand new regional hubs in Singapore and Jakarta. These additions aim to serve our expanding portfolio of enterprise clients operating across the APAC region.</p><p>The expansion enables on-the-ground support for local risk transfer strategies, supply chain containment advisory, and multi-modal logistics insurance solutions.</p>',
                'content_type' => 'News',
                'reading_time' => '3 min read',
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subDays(1),
                'cats' => ['Trade', 'Risk Management'],
                'ind' => ['Freight'],
                'rol' => ['Manager', 'Client'],
                'tgs' => ['Global Economy', 'Supply Chain']
            ],
            [
                'title' => 'CRI Named Top Underwriting Consultancy of the Year',
                'excerpt' => 'CRI receives prestigious industry recognition for its quantitative threat analysis models and corporate insurance risk engineering.',
                'content' => '<p>We are thrilled to share that CRI has been named the Boutique Underwriting Advisory of the Year at the 2026 Insurance Excellence Awards.</p><p>Our dedicated analysts, risk engineers, and claim advocates continue to push boundaries by deploying real-time predictive dashboards for mid-market corporate clients globally.</p>',
                'content_type' => 'News',
                'reading_time' => '2 min read',
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subDays(3),
                'cats' => ['Insurance', 'Risk Management'],
                'ind' => ['Financial Institutions'],
                'rol' => ['Investor', 'Underwriter'],
                'tgs' => ['Compliance']
            ],
            [
                'title' => 'New Regulatory Mandate Enacted for Temperature-Controlled Cargo',
                'excerpt' => 'CRI issues a critical regulatory compliance guidance paper on shifting cold chain guidelines for international shipping.',
                'content' => '<p>International regulators have finalized the 2026 Cold Chain Standard, introducing mandatory temperature logging and backup container redundancy parameters.</p><p>Our regulatory compliance advisory team has compiled a brief guide to help logistics directors and retail supply managers align with the new protocols without losing operational momentum.</p>',
                'content_type' => 'News',
                'reading_time' => '5 min read',
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subDays(4),
                'cats' => ['Trade', 'Risk Management'],
                'ind' => ['Freight', 'Retail & Warehouse'],
                'rol' => ['Manager', 'Client'],
                'tgs' => ['Supply Chain', 'Compliance']
            ]
        ];

        foreach ($insightsData as $data) {
            $insight = Insight::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'content' => $data['content'],
                    'content_type' => $data['content_type'],
                    'reading_time' => $data['reading_time'],
                    'is_featured' => $data['is_featured'],
                    'status' => $data['status'],
                    'published_at' => $data['published_at'],
                    'created_by' => $adminId,
                    'meta_title' => $data['title'],
                    'meta_description' => $data['excerpt'],
                    'schema_json' => [
                        '@context' => 'https://schema.org',
                        '@type' => $data['content_type'] === 'Podcast' ? 'PodcastEpisode' : 'NewsArticle',
                        'headline' => $data['title'],
                        'description' => $data['excerpt']
                    ]
                ]
            );

            // Sync categories
            $catIds = InsightCategory::whereIn('name', $data['cats'])->pluck('id')->toArray();
            $insight->categories()->sync($catIds);

            // Sync industries
            $indIds = InsightIndustry::whereIn('name', $data['ind'])->pluck('id')->toArray();
            $insight->industries()->sync($indIds);

            // Sync roles
            $rolIds = InsightRole::whereIn('name', $data['rol'])->pluck('id')->toArray();
            $insight->roles()->sync($rolIds);

            // Sync tags
            $tagIds = InsightTag::whereIn('name', $data['tgs'])->pluck('id')->toArray();
            $insight->tags()->sync($tagIds);
        }
    }
}
