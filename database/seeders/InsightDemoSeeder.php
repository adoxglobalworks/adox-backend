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
use Faker\Factory as Faker;

class InsightDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $admin = User::where('email', 'admin@example.com')->first();
        $adminId = $admin ? $admin->id : 1;

        // Fetch all dependencies to assign randomly
        $categories = InsightCategory::all();
        $industries = InsightIndustry::all();
        $roles = InsightRole::all();

        // If categories, industries, or roles are missing, run CmsPageSeeder / InsightSeeder first
        if ($categories->isEmpty()) {
            $this->call(InsightSeeder::class);
            $categories = InsightCategory::all();
            $industries = InsightIndustry::all();
            $roles = InsightRole::all();
        }

        // Create or get some tags
        $tagNames = ['Compliance', 'Supply Chain', 'Cybersecurity', 'Climate Change', 'Claims Advocacy', 'Underwriting', 'Reinsurance', 'Liability', 'Strategy', 'Workplace Safety'];
        $tags = [];
        foreach ($tagNames as $name) {
            $tags[] = InsightTag::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'status' => true]
            );
        }

        // Patterns to generate realistic title & content
        $industriesList = ['Aviation', 'Marine', 'Real Estate', 'Logistics', 'Construction', 'Tech', 'Healthcare', 'Energy'];
        $topicsList = [
            'Trade' => [
                'Tariff Changes and Trade Route Bottlenecks',
                'Global Shipping and Port Delay Risk Mitigation',
                'Cross-Border Customs Audit Compliance',
                'Import-Export Liability and Regulatory Sanctions',
                'Supply Chain Resilience Against Geopolitical Conflicts'
            ],
            'Technology' => [
                'AI Underwriting Automation and Ethical Risks',
                'Ransomware Defense in Critical Infrastructure',
                'Cyber Insurance Market Volatility and Underwriting Trends',
                'Data Privacy Standards and Corporate Breaches',
                'Cloud Outage Liability and Business Interruption Policies'
            ],
            'Weather' => [
                'Climate Change Modeling for Flood Insurance Rates',
                'Wildfire Liability Assessment for Electric Utilities',
                'Severe Weather Planning for Offshore Energy Facilities',
                'Catastrophic Property Loss Claims Trends',
                'Parametric Insurance for Agricultural Drought Protections'
            ],
            'Workforce' => [
                'Mental Health and Corporate Liability Frameworks',
                'Remote Work Cybersecurity Regulations',
                'Ergonomic Claims Mitigation in Logistics Hubs',
                'Talent Retention in a High-Stress Advisory Market',
                'Workplace Accident Claims Trends and Safety Standards'
            ],
            'Risk Management' => [
                'Enterprise Risk Assessment for Commercial Mergers',
                'Business Interruption Coverage Under Inflation Pressure',
                'Fraud Prevention Auditing in Corporate Claims',
                'Directors and Officers (D&O) Liability Exposure',
                'ESG Metrics and the Impact on Corporate Insurance Placement'
            ],
            'Insurance' => [
                'Global Reinsurance Capital Trends and Rate Hikes',
                'Captive Insurance Formation for Mid-Market Enterprises',
                'Complex Property Damage Claims Settlement Guides',
                'Third-Party Bodily Injury Claim Best Practices',
                'Premium Cost Optimization in Hard Insurance Markets'
            ]
        ];

        $contentTypes = ['Article', 'Report', 'Podcast', 'News', 'Video'];

        // Generate 50 insights
        for ($i = 1; $i <= 50; $i++) {
            // Select category round-robin to ensure equal distribution
            $category = $categories->get(($i - 1) % $categories->count());
            
            // Generate realistic title based on the category's theme
            $categoryName = $category->name;
            $themeTopics = $topicsList[$categoryName] ?? ['General Risk and Insurance Strategic Trends'];
            $baseTopic = $themeTopics[array_rand($themeTopics)];
            $industryName = $industriesList[array_rand($industriesList)];
            
            $titleTemplates = [
                "{$baseTopic} in the {$industryName} Industry",
                "Navigating {$baseTopic}: A Guide for {$industryName} Leaders",
                "How {$industryName} Enterprises are Addressing {$baseTopic}",
                "The Impact of {$baseTopic} on {$industryName} Sector Growth",
                "Case Study: Managing {$baseTopic} inside {$industryName} Projects"
            ];
            
            $title = $titleTemplates[array_rand($titleTemplates)];
            
            // Ensure unique slug
            $slug = Str::slug($title) . '-' . $i;

            $excerpt = "An in-depth look at {$title}. We discuss the key drivers of risk, recent regulatory shifts, and proactive steps organizations can take to protect their operations.";

            $content = "<h2>Introduction</h2>";
            $content .= "<p>In recent years, the intersection of <strong>" . htmlspecialchars($categoryName) . "</strong> and the <em>" . htmlspecialchars($industryName) . "</em> sector has presented unique hurdles and opportunities for risk professionals. This report explores how companies can deploy strategy-driven solutions to insulate their assets.</p>";
            $content .= "<h2>Key Risk Factors</h2>";
            $content .= "<p>" . $faker->paragraph(4) . "</p>";
            $content .= "<ul>";
            $content .= "<li><strong>Regulatory Compliance:</strong> Adapting to localized guidelines remains a high-priority operational challenge.</li>";
            $content .= "<li><strong>Financial Volatility:</strong> Rising replacement costs and premium rate increases force tighter budgets.</li>";
            $content .= "<li><strong>Operational Disruptions:</strong> Unforeseen delays heavily impact timelines and contractual deliverables.</li>";
            $content .= "</ul>";
            $content .= "<h2>Strategic Recommendations</h2>";
            $content .= "<p>" . $faker->paragraph(3) . "</p>";
            $content .= "<p>Working alongside an experienced broker like CRI helps identify coverage gaps and optimize policy terms before critical issues arise.</p>";

            $contentType = $contentTypes[array_rand($contentTypes)];
            $readingTime = $contentType === 'Podcast' || $contentType === 'Video' 
                ? rand(10, 45) . ' mins' 
                : rand(3, 12) . ' min read';

            $insight = Insight::updateOrCreate(
                ['slug' => $slug],
                [
                    'title'            => $title,
                    'excerpt'          => $excerpt,
                    'content'          => $content,
                    'content_type'     => $contentType,
                    'reading_time'     => $readingTime,
                    'is_featured'      => ($i % 7 === 0), // Spread featured posts
                    'status'           => 'published',
                    'published_at'     => now()->subDays(rand(1, 180)),
                    'created_by'       => $adminId,
                    'meta_title'       => $title,
                    'meta_description' => $excerpt,
                    'schema_json'      => [
                        '@context' => 'https://schema.org',
                        '@type'    => $contentType === 'Podcast' ? 'PodcastEpisode' : 'NewsArticle',
                        'headline' => $title,
                        'description' => $excerpt
                    ]
                ]
            );

            // Sync category
            $insight->categories()->sync([$category->id]);

            // Sync random industry (1 or 2)
            $randomIndustries = $industries->random(rand(1, 2))->pluck('id')->toArray();
            $insight->industries()->sync($randomIndustries);

            // Sync random role (1 or 2)
            $randomRoles = $roles->random(rand(1, 2))->pluck('id')->toArray();
            $insight->roles()->sync($randomRoles);

            // Sync random tags (2 or 3)
            $randomTags = collect($tags)->random(rand(2, 3))->pluck('id')->toArray();
            $insight->tags()->sync($randomTags);
        }

        // Clear the insights cache
        \Illuminate\Support\Facades\Cache::flush();
    }
}
