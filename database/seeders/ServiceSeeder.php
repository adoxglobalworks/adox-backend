<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Seed Adox Global service categories and services matching adox-frontend/app/services/page.jsx.
     */
    public function run(): void
    {
        $catalog = [
            [
                'name'          => 'Performance Marketing',
                'slug'          => 'performance-marketing',
                'enquiry_label' => 'Paid Ads',
                'sort_order'    => 1,
                'services'      => [
                    ['title' => 'Google Ads', 'slug' => 'google-ads'],
                    ['title' => 'Meta Ads', 'slug' => 'meta-ads'],
                    ['title' => 'YouTube Ads', 'slug' => 'youtube-ads'],
                    ['title' => 'LinkedIn Ads', 'slug' => 'linkedin-ads'],
                    ['title' => 'Snapchat Ads', 'slug' => 'snapchat-ads'],
                    ['title' => 'TikTok Ads', 'slug' => 'tiktok-ads'],
                    ['title' => 'E-commerce Ads', 'slug' => 'ecommerce-ads'],
                    ['title' => 'OpenAI Ads', 'slug' => 'openai-ads'],
                ],
            ],
            [
                'name'          => 'Social Media Marketing',
                'slug'          => 'social-media-marketing',
                'enquiry_label' => 'Social Media',
                'sort_order'    => 2,
                'services'      => [
                    ['title' => 'Social Media Strategy', 'slug' => 'social-media-strategy'],
                    ['title' => 'Social Media Management', 'slug' => 'social-media-management'],
                    ['title' => 'Social Media Optimization', 'slug' => 'social-media-optimization'],
                    ['title' => 'Social Media Content Creation', 'slug' => 'social-media-content-creation'],
                ],
            ],
            [
                'name'          => 'Search Engine Optimisation',
                'slug'          => 'search-engine-optimization',
                'enquiry_label' => 'SEO',
                'sort_order'    => 3,
                'services'      => [
                    ['title' => 'Local SEO Services', 'slug' => 'local-seo'],
                    ['title' => 'E-commerce SEO Services', 'slug' => 'ecommerce-seo'],
                    ['title' => 'International SEO', 'slug' => 'international-seo'],
                ],
            ],
            [
                'name'          => 'AEO & AI Search',
                'slug'          => 'aeo-ai-search',
                'enquiry_label' => 'AEO & AI Search',
                'sort_order'    => 4,
                'services'      => [
                    ['title' => 'Answer Engine Optimization', 'slug' => 'answer-engine-optimization'],
                    ['title' => 'Generative Engine Optimization', 'slug' => 'generative-engine-optimization'],
                    ['title' => 'AI Search Optimization', 'slug' => 'ai-search-optimization'],
                    ['title' => 'Google AI Overviews Optimization', 'slug' => 'google-ai-overviews-optimization'],
                    ['title' => 'ChatGPT / AI Visibility', 'slug' => 'chatgpt-ai-visibility'],
                ],
            ],
            [
                'name'          => 'Website Development',
                'slug'          => 'website-development',
                'enquiry_label' => 'Web Development',
                'sort_order'    => 5,
                'services'      => [
                    ['title' => 'Website Design & Development', 'slug' => 'website-design-development'],
                    ['title' => 'UI & UX Design', 'slug' => 'ui-ux-design'],
                    ['title' => 'Software Development', 'slug' => 'software-development'],
                    ['title' => 'App Development', 'slug' => 'app-development'],
                    ['title' => 'E-commerce Web Development', 'slug' => 'ecommerce-web-development'],
                    ['title' => 'Custom ERP Development', 'slug' => 'custom-erp-development'],
                    ['title' => 'Custom LLM Development', 'slug' => 'custom-llm-development'],
                ],
            ],
            [
                'name'          => 'Content Marketing',
                'slug'          => 'content-marketing',
                'enquiry_label' => 'Content',
                'sort_order'    => 6,
                'services'      => [
                    ['title' => 'Content Strategy', 'slug' => 'content-strategy'],
                    ['title' => 'SEO Content Creation', 'slug' => 'seo-content-creation'],
                    ['title' => 'Web Content Creation', 'slug' => 'web-content-creation'],
                    ['title' => 'Social Media Content', 'slug' => 'social-media-content'],
                    ['title' => 'Video Content Marketing', 'slug' => 'video-content-marketing'],
                    ['title' => 'Lead Generation Content', 'slug' => 'lead-generation-content'],
                    ['title' => 'Content Optimization', 'slug' => 'content-optimization'],
                ],
            ],
            [
                'name'          => 'Branding',
                'slug'          => 'branding',
                'enquiry_label' => 'Branding',
                'sort_order'    => 7,
                'services'      => [
                    ['title' => 'Branding Strategy', 'slug' => 'branding-strategy'],
                    ['title' => 'Logo Creation', 'slug' => 'logo-creation'],
                    ['title' => 'Brand Book & Kit', 'slug' => 'brand-book-kit'],
                    ['title' => 'Packaging Design', 'slug' => 'packaging-design'],
                    ['title' => 'Brand Assets', 'slug' => 'brand-assets'],
                    ['title' => 'Brand Narration', 'slug' => 'brand-narration'],
                ],
            ],
            [
                'name'          => 'PR & Reputation Management',
                'slug'          => 'pr-strategy-consulting',
                'enquiry_label' => 'PR & Reputation',
                'sort_order'    => 8,
                'services'      => [
                    ['title' => 'PR Strategy Development', 'slug' => 'pr-strategy-development'],
                    ['title' => 'Brand Development', 'slug' => 'brand-development'],
                    ['title' => 'Reputation Management', 'slug' => 'reputation-management'],
                    ['title' => 'PR Campaign Planning', 'slug' => 'pr-campaign-planning'],
                ],
            ],
            [
                'name'          => 'Strategic Consulting',
                'slug'          => 'consultation-services',
                'enquiry_label' => 'Consulting',
                'sort_order'    => 9,
                'services'      => [
                    ['title' => 'Auditing', 'slug' => 'digital-marketing-audit'],
                    ['title' => 'Digital Marketing Strategy', 'slug' => 'digital-marketing-strategy'],
                    ['title' => 'Channel Strategy', 'slug' => 'channel-strategy'],
                    ['title' => 'Content Marketing Consultation', 'slug' => 'content-marketing-consultation'],
                    ['title' => 'Social Media Consultation', 'slug' => 'social-media-consultation'],
                    ['title' => 'SEO Consultation', 'slug' => 'seo-consultation'],
                    ['title' => 'Performance Marketing Consultation', 'slug' => 'performance-marketing-consultation'],
                    ['title' => 'Website & Conversion Consultation', 'slug' => 'website-conversion-consultation'],
                    ['title' => 'Team Consultation', 'slug' => 'team-consultation'],
                    ['title' => 'Analytics & Measurement Consultation', 'slug' => 'analytics-measurement-consultation'],
                ],
            ],
        ];

        foreach ($catalog as $catData) {
            $category = ServiceCategory::updateOrCreate(
                ['slug' => $catData['slug']],
                [
                    'name'          => $catData['name'],
                    'enquiry_label' => $catData['enquiry_label'],
                    'sort_order'    => $catData['sort_order'],
                    'status'        => true,
                ]
            );

            foreach ($catData['services'] as $index => $svc) {
                Service::updateOrCreate(
                    ['slug' => $svc['slug']],
                    [
                        'service_category_id' => $category->id,
                        'category'            => $category->slug,
                        'title'               => $svc['title'],
                        'sort_order'          => $index + 1,
                        'status'              => true,
                    ]
                );
            }
        }
    }
}
