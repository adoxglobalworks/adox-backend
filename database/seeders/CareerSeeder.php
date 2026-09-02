<?php

namespace Database\Seeders;

use App\Models\Career;
use App\Models\CareerCategory;
use App\Models\CareerResource;
use App\Models\CareerContactInformation;
use App\Models\CareerBanner;
use App\Models\CareerApplication;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CareerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create mock files in public storage
        Storage::disk('public')->makeDirectory('careers');
        Storage::disk('public')->makeDirectory('resumes');

        Storage::disk('public')->put('careers/slide1.jpg', 'Fake Image Content Slide 1');
        Storage::disk('public')->put('careers/slide2.jpg', 'Fake Image Content Slide 2');
        Storage::disk('public')->put('careers/slide3.jpg', 'Fake Image Content Slide 3');
        Storage::disk('public')->put('careers/avp_featured.jpg', 'Fake AVP Job Image Content');
        Storage::disk('public')->put('careers/dev_featured.jpg', 'Fake Developer Job Image Content');
        Storage::disk('public')->put('careers/promo_banner.jpg', 'Fake Promo Banner Image Content');

        Storage::disk('public')->put('resumes/john_doe_resume.pdf', 'This is a mock PDF resume file for John Doe.');
        Storage::disk('public')->put('resumes/jane_smith_resume.pdf', 'This is a mock PDF resume file for Jane Smith.');

        // 2. Seed Career Categories
        $categories = [
            [
                'name'        => 'Business Services',
                'slug'        => 'business-services',
                'description' => 'Careers in Professional Services, Advisory, and Account Management.',
                'sort_order'  => 1,
                'status'      => true,
            ],
            [
                'name'        => 'Technology & Product',
                'slug'        => 'tech-product',
                'description' => 'Software engineering, Product design, Infrastructure, and Security.',
                'sort_order'  => 2,
                'status'      => true,
            ],
            [
                'name'        => 'Marketing & Communications',
                'slug'        => 'marketing-comms',
                'description' => 'Brand strategy, Public relations, Content, and Digital marketing.',
                'sort_order'  => 3,
                'status'      => true,
            ],
            [
                'name'        => 'HR & Talent Acquisition',
                'slug'        => 'hr-talent',
                'description' => 'People Operations, Recruitment, Culture, and Employee Engagement.',
                'sort_order'  => 4,
                'status'      => true,
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = CareerCategory::create($cat);
        }

        // 3. Seed Careers (Job posts)
        $jobs = [
            [
                'title'                   => 'Assistant Vice President - PSG',
                'slug'                    => 'assistant-vice-president-psg',
                'short_description'       => 'Lead PSG professional services, manage enterprise client relations, and coordinate key advisory portfolios.',
                'description'             => '<h3>About the Role</h3><p>We are seeking a highly accomplished and dynamic Assistant Vice President (AVP) to join our Professional Services Group (PSG). In this leadership role, you will be responsible for defining operational strategies, nurturing corporate accounts, and spearheading client engagement plans.</p><h4>Key Responsibilities</h4><ul><li>Supervise portfolio teams and deliver high-standard risk management solutions.</li><li>Foster strategic relationships with key corporate decision makers.</li><li>Collaborate with cross-functional leadership to exceed operational KPIs.</li></ul><h4>Qualifications & Skills</h4><ul><li>Bachelor’s or Master’s degree in Business Administration, Finance, or equivalent.</li><li>8+ years of experience in corporate services or advisory.</li><li>Exceptional negotiation, leadership, and verbal communication skills.</li></ul>',
                'location'                => 'Dubai, UAE',
                'working_style'           => 'Office Based',
                'category_id'             => $categoryModels['business-services']->id,
                'language'                => 'English',
                'employment_type'         => 'Full Time',
                'department'              => 'PSG - Professional Services Group',
                'experience_required'     => '8+ Years',
                'salary_range'            => 'AED 25,000 - 35,000 / Month',
                'application_button_text' => 'Apply Now',
                'featured_image'          => 'avp_featured.jpg',
                'published_at'            => now()->subDays(5),
                'status'                  => 'Published',
                'sort_order'              => 1,
            ],
            [
                'title'                   => 'Senior Frontend Developer (Next.js)',
                'slug'                    => 'senior-frontend-developer-nextjs',
                'short_description'       => 'Build high-performance corporate web applications and portals using Next.js, React, and Tailwind CSS.',
                'description'             => '<h3>About the Role</h3><p>We are looking for a Senior Frontend Developer with a passion for user experience and modern web technologies. You will drive the development of our customer-facing Next.js portal and internal dashboard components.</p><h4>Key Responsibilities</h4><ul><li>Develop responsive, accessible, and fast React components.</li><li>Integrate with Laravel REST APIs and optimize client-side state management.</li><li>Participate in code reviews and advocate for frontend best practices.</li></ul><h4>Qualifications & Skills</h4><ul><li>Strong proficiency in JavaScript/TypeScript, React, and Next.js (App Router).</li><li>5+ years of experience in modern frontend development.</li><li>Experience with CSS frameworks like Tailwind CSS or Bootstrap 5.</li></ul>',
                'location'                => 'Dubai, UAE',
                'working_style'           => 'Hybrid',
                'category_id'             => $categoryModels['tech-product']->id,
                'language'                => 'English',
                'employment_type'         => 'Full Time',
                'department'              => 'Technology & Innovation',
                'experience_required'     => '5+ Years',
                'salary_range'            => 'AED 18,000 - 24,000 / Month',
                'application_button_text' => 'Apply Online',
                'featured_image'          => 'dev_featured.jpg',
                'published_at'            => now()->subDays(2),
                'status'                  => 'Published',
                'sort_order'              => 2,
            ],
            [
                'title'                   => 'Marketing Manager',
                'slug'                    => 'marketing-manager',
                'short_description'       => 'Execute global branding campaigns and grow our lead generation channels in the region.',
                'description'             => '<h3>About the Role</h3><p>We are recruiting an experienced Marketing Manager to oversee our brand strategies and client acquisition campaigns across digital and traditional media.</p><h4>Key Responsibilities</h4><ul><li>Formulate annual marketing budgets and campaign rollouts.</li><li>Analyze traffic and lead sources to optimize marketing ROI.</li><li>Coordinate with agencies for creative asset production.</li></ul>',
                'location'                => 'London, UK',
                'working_style'           => 'Remote',
                'category_id'             => $categoryModels['marketing-comms']->id,
                'language'                => 'English',
                'employment_type'         => 'Full Time',
                'department'              => 'Marketing & Corporate Affairs',
                'experience_required'     => '4+ Years',
                'salary_range'            => 'GBP 45,000 - 55,000 / Year',
                'application_button_text' => 'Submit CV',
                'featured_image'          => null,
                'published_at'            => now()->subDay(),
                'status'                  => 'Published',
                'sort_order'              => 3,
            ],
            [
                'title'                   => 'HR Generalist (Talent Acquisition)',
                'slug'                    => 'hr-generalist-talent-acquisition',
                'short_description'       => 'Manage end-to-end recruitment lifecycle and enhance candidate onboarding processes.',
                'description'             => '<h3>About the Role</h3><p>Join our HR team to build our talent pipeline across international branches.</p>',
                'location'                => 'Dubai, UAE',
                'working_style'           => 'Office Based',
                'category_id'             => $categoryModels['hr-talent']->id,
                'language'                => 'English',
                'employment_type'         => 'Full Time',
                'department'              => 'Human Resources',
                'experience_required'     => '3+ Years',
                'salary_range'            => 'AED 12,000 - 15,000 / Month',
                'application_button_text' => 'Apply Now',
                'featured_image'          => null,
                'published_at'            => null,
                'status'                  => 'Draft',
                'sort_order'              => 4,
            ],
        ];

        $careerModels = [];
        foreach ($jobs as $job) {
            $careerModels[$job['slug']] = Career::create($job);
        }

        // 4. Seed Sidebar Resources
        $resources = [
            [
                'title'       => 'CRI Corporate Benefits Booklet',
                'description' => 'Understand our healthcare coverage, continuous learning allowances, wellness programs, and remote work policy.',
                'button_text' => 'Download PDF',
                'button_url'  => '/storage/resources/cri_benefits.pdf',
                'sort_order'  => 1,
                'status'      => true,
            ],
            [
                'title'       => 'Interview Preparation Guide',
                'description' => 'Get insider tips on our multi-stage interview pipeline, technical assessments, and cultural fit evaluation.',
                'button_text' => 'Read Guide',
                'button_url'  => 'https://cri-insurance.com/careers/interview-tips',
                'sort_order'  => 2,
                'status'      => true,
            ],
            [
                'title'       => 'Relocation Assistance Program',
                'description' => 'Moving to Dubai? See how CRI supports visas, initial accommodation, and moving allowances for global hires.',
                'button_text' => 'View Assistance Details',
                'button_url'  => '/storage/resources/relocation_guide.pdf',
                'sort_order'  => 3,
                'status'      => true,
            ],
        ];

        foreach ($resources as $res) {
            CareerResource::create($res);
        }

        // 5. Seed Contact Information
        // Rule: Only one contact record active at any time. We will seed one active and one inactive.
        CareerContactInformation::create([
            'office_name' => 'Dubai Headquarters',
            'address'     => 'CRI Group, Level 15, Marina Plaza, Dubai Marina, Dubai, United Arab Emirates',
            'phone'       => '+971 4 123 4567',
            'email'       => 'careers@cri-insurance.com',
            'map_url'     => 'https://maps.google.com/?q=Marina+Plaza+Dubai',
            'sort_order'  => 1,
            'status'      => true,
        ]);

        CareerContactInformation::create([
            'office_name' => 'London Branch Office',
            'address'     => 'CRI Group, 20 Broadgate, London, EC2M 2QS, United Kingdom',
            'phone'       => '+44 20 7123 4567',
            'email'       => 'uk-careers@cri-insurance.com',
            'map_url'     => 'https://maps.google.com/?q=Broadgate+London',
            'sort_order'  => 2,
            'status'      => false,
        ]);

        // 6. Seed Career Promotional Banner
        $banner = CareerBanner::create([
            'title'          => 'Shape the Future of Insurance',
            'subtitle'       => 'Join a global team of specialists who drive innovation daily.',
            'description'    => 'At CRI, we nurture individual potential, build dynamic career paths, and challenge teams to design intelligent risk solutions for global businesses.',
            'featured_image' => 'promo_banner.jpg',
            'stat_1_title'   => 'Global Offices',
            'stat_1_value'   => '5+',
            'stat_2_title'   => 'Team Members',
            'stat_2_value'   => '250+',
            'stat_3_title'   => 'Nationalities',
            'stat_3_value'   => '25+',
            'sort_order'     => 1,
            'status'         => true,
        ]);

        // Seed banner slide gallery thumbnails
        $banner->gallery()->createMany([
            [
                'image'      => 'slide1.jpg',
                'sort_order' => 1,
            ],
            [
                'image'      => 'slide2.jpg',
                'sort_order' => 2,
            ],
            [
                'image'      => 'slide3.jpg',
                'sort_order' => 3,
            ]
        ]);

        // 7. Seed Job Applications
        CareerApplication::create([
            'career_id'     => $careerModels['assistant-vice-president-psg']->id,
            'full_name'     => 'John Doe',
            'email'         => 'john.doe@example.com',
            'phone'         => '+971 50 123 4567',
            'resume'        => 'john_doe_resume.pdf',
            'cover_letter'  => 'I am highly interested in the AVP PSG position. I have over 10 years of business leadership experience.',
            'linkedin_url'  => 'https://linkedin.com/in/johndoe-mock',
            'portfolio_url' => null,
            'status'        => 'New',
        ]);

        CareerApplication::create([
            'career_id'     => $careerModels['senior-frontend-developer-nextjs']->id,
            'full_name'     => 'Jane Smith',
            'email'         => 'jane.smith@example.com',
            'phone'         => '+971 55 987 6543',
            'resume'        => 'jane_smith_resume.pdf',
            'cover_letter'  => 'I have been building Next.js apps for 4 years. Find my portfolio link enclosed.',
            'linkedin_url'  => 'https://linkedin.com/in/janesmith-mock',
            'portfolio_url' => 'https://janesmith-portfolio-mock.dev',
            'status'        => 'Shortlisted',
        ]);
    }
}
