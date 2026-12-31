<?php

namespace Tests\Feature;

use App\Models\BlogComment;
use App\Models\Enquiry;
use App\Models\Insight;
use App\Models\NewsletterSubscription;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdoxApiV1Test extends TestCase
{
    use RefreshDatabase;

    public function test_v1_health_endpoint_returns_ok(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response->assertOk()
            ->assertJson([
                'status' => 'ok',
            ]);
    }

    public function test_enquiry_can_be_submitted_with_adox_frontend_payload(): void
    {
        $response = $this->postJson('/api/v1/enquiries', [
            'name'    => 'Akhil Kumar',
            'email'   => 'akhil@example.com',
            'phone'   => '+91 98765 43210',
            'service' => 'SEO',
            'message' => 'Looking to grow organic traffic.',
            'page'    => '/contact',
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure(['status', 'message', 'data' => ['id']]);

        $this->assertDatabaseHas('enquiries', [
            'email'       => 'akhil@example.com',
            'service'     => 'SEO',
            'source_page' => '/contact',
            'status'      => 'new',
        ]);
    }

    public function test_enquiry_validation_rejects_missing_and_invalid_fields(): void
    {
        $response = $this->postJson('/api/v1/enquiries', [
            'email' => 'not-an-email',
            'phone' => '123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'phone']);
    }

    public function test_enquiry_honeypot_silently_drops_spam(): void
    {
        $response = $this->postJson('/api/v1/enquiries', [
            'name'            => 'Bot',
            'email'           => 'bot@spam.test',
            'phone'           => '+91 98765 43210',
            'company_website' => 'https://spam.test',
        ]);

        $response->assertCreated();
        $this->assertSame(0, Enquiry::count());
    }

    public function test_newsletter_subscription_creates_and_handles_duplicates(): void
    {
        $first = $this->postJson('/api/v1/newsletter/subscribe', [
            'email' => 'Reader@Example.COM',
            'page'  => '/blogs',
        ]);

        $first->assertCreated()
            ->assertJsonPath('data.already_subscribed', false);

        $this->assertDatabaseHas('newsletter_subscriptions', [
            'email'  => 'reader@example.com',
            'status' => 'subscribed',
        ]);

        $second = $this->postJson('/api/v1/newsletter/subscribe', [
            'email' => 'reader@example.com',
        ]);

        $second->assertOk()
            ->assertJsonPath('data.already_subscribed', true);

        $this->assertSame(1, NewsletterSubscription::count());
    }

    public function test_newsletter_honeypot_silently_drops_spam(): void
    {
        $this->postJson('/api/v1/newsletter/subscribe', [
            'email'           => 'bot@spam.test',
            'company_website' => 'https://spam.test',
        ])->assertCreated();

        $this->assertSame(0, NewsletterSubscription::count());
    }

    public function test_blog_comment_submission_defaults_to_pending_and_listing_returns_only_approved(): void
    {
        $insight = Insight::create([
            'title'        => 'SEO Trends 2026',
            'slug'         => 'seo-trends-2026',
            'content_type' => 'Article',
            'excerpt'      => 'Summary of SEO trends.',
            'content'      => '<p>Content</p>',
            'status'       => 'Published',
            'published_at' => now(),
        ]);

        $submit = $this->postJson('/api/v1/blog-comments', [
            'name'      => 'Jane Doe',
            'email'     => 'jane@example.com',
            'comment'   => 'This is a really useful guide on SEO.',
            'blog_slug' => 'seo-trends-2026',
        ]);

        $submit->assertCreated()
            ->assertJsonPath('data.status', 'pending');

        $this->assertDatabaseHas('blog_comments', [
            'insight_id' => $insight->id,
            'blog_slug'  => 'seo-trends-2026',
            'status'     => 'pending',
        ]);

        // Pending comment must not be publicly returned
        $this->getJson('/api/v1/blogs/seo-trends-2026/comments')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        // Approve comment and ensure email/ip are hidden
        BlogComment::where('blog_slug', 'seo-trends-2026')->update(['status' => 'approved']);

        $listing = $this->getJson('/api/v1/blogs/seo-trends-2026/comments');
        $listing->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Jane Doe')
            ->assertJsonMissingPath('data.0.email')
            ->assertJsonMissingPath('data.0.ip_address');
    }

    public function test_blog_comment_validates_minimum_length(): void
    {
        $this->postJson('/api/v1/blog-comments', [
            'name'    => 'Jane',
            'email'   => 'jane@example.com',
            'comment' => 'Too short',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['comment']);
    }

    public function test_adox_career_application_accepts_frontend_multipart_payload(): void
    {
        Storage::fake('public');

        $cv = UploadedFile::fake()->create('resume.pdf', 200, 'application/pdf');

        $response = $this->post('/api/v1/career-applications', [
            'name'       => 'Priya Nair',
            'email'      => 'priya@example.com',
            'phone'      => '+91 98765 00000',
            'role'       => 'SEO Executive',
            'experience' => '1–2 Years',
            'portfolio'  => 'https://linkedin.com/in/priyanair',
            'cv'         => $cv,
            'message'    => 'Excited to join Adox Global.',
            'consent'    => 'on',
        ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure(['status', 'message', 'data' => ['id']]);

        $this->assertDatabaseHas('career_applications', [
            'email'         => 'priya@example.com',
            'full_name'     => 'Priya Nair',
            'role'          => 'SEO Executive',
            'experience'    => '1–2 Years',
            'portfolio_url' => 'https://linkedin.com/in/priyanair',
            'consent_given' => true,
            'source'        => 'adox-frontend',
        ]);
    }

    public function test_adox_career_application_requires_consent_and_valid_cv(): void
    {
        Storage::fake('public');

        $badFile = UploadedFile::fake()->create('malware.exe', 50, 'application/octet-stream');

        $this->post('/api/v1/career-applications', [
            'name'  => 'Bad Applicant',
            'email' => 'bad@example.com',
            'phone' => '+91 98765 00000',
            'role'  => 'SEO Executive',
            'cv'    => $badFile,
        ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['cv', 'consent']);
    }

    public function test_legacy_cri_report_server_debug_routes_are_removed(): void
    {
        $this->post('/test-report-server')->assertNotFound();
        $this->get('/employee-report')->assertNotFound();
    }

    public function test_admin_dashboard_shows_only_adox_modules(): void
    {
        $admin = \App\Models\User::factory()->create();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk()
            ->assertSee('Adox Dashboard')
            ->assertSee('Services')
            ->assertSee('Blogs')
            ->assertSee('Portfolios')
            ->assertSee('/api/v1/services')
            ->assertSee('/api/v1/portfolios')
            ->assertSee('/api/v1/enquiries')
            ->assertSee('/api/v1/newsletter/subscribe')
            ->assertSee('/api/v1/blog-comments')
            ->assertDontSee('Crossroads Insurance')
            ->assertDontSee('Pages Management')
            ->assertDontSee('Capabilities')
            ->assertDontSee('Hero Slides')
            ->assertDontSee('Revenue Ranges')
            ->assertDontSee('Employee Ranges');
    }

    public function test_services_api_lists_filters_and_shows_by_slug(): void
    {
        Service::create([
            'title'       => 'Search Engine Optimization',
            'slug'        => 'seo',
            'category'    => 'marketing',
            'is_featured' => true,
            'status'      => true,
        ]);
        Service::create([
            'title'       => 'Inactive Service',
            'slug'        => 'inactive',
            'category'    => 'marketing',
            'is_featured' => false,
            'status'      => false,
        ]);

        $this->getJson('/api/v1/services?category=marketing&featured=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'seo');

        $this->getJson('/api/v1/services/seo')
            ->assertOk()
            ->assertJsonPath('data.title', 'Search Engine Optimization');

        $this->getJson('/api/v1/services/inactive')->assertNotFound();
    }

    public function test_portfolios_api_lists_filters_and_shows_by_slug(): void
    {
        Portfolio::create([
            'title'       => 'Jewellery Brand Growth',
            'slug'        => 'jewellery-brand-growth',
            'category'    => 'ads',
            'industry'    => 'ecommerce',
            'client_name' => 'Example Jewellers',
            'results'     => [['label' => 'ROAS', 'value' => '4.2x']],
            'is_featured' => true,
            'status'      => true,
        ]);

        $this->getJson('/api/v1/portfolios?category=ads&industry=ecommerce')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'jewellery-brand-growth');

        $this->getJson('/api/v1/portfolios/jewellery-brand-growth')
            ->assertOk()
            ->assertJsonPath('data.results.0.value', '4.2x');

        $this->getJson('/api/v1/portfolios/does-not-exist')->assertNotFound();
    }

    public function test_page_cms_and_cri_only_routes_are_removed(): void
    {
        $this->getJson('/api/v1/pages/home-page')->assertNotFound();
        $this->getJson('/api/v1/cms/home-page')->assertNotFound();
        $this->getJson('/api/v1/homepage/hero-slides')->assertNotFound();
        $this->getJson('/api/v1/contact-page')->assertNotFound();
        $this->getJson('/api/v1/capabilities')->assertNotFound();
        $this->getJson('/api/v1/industries')->assertNotFound();
        $this->getJson('/api/v1/news')->assertNotFound();
    }

    public function test_admin_can_view_and_manage_enquiries_and_dashboard_lists_them(): void
    {
        $admin = \App\Models\User::factory()->create();
        $enquiry = Enquiry::create([
            'name'         => 'Neha Menon',
            'email'        => 'neha@example.com',
            'phone'        => '+91 98765 11111',
            'service'      => 'Social Media Marketing',
            'message'      => 'Interested in a monthly retainer.',
            'source_page'  => '/contact',
            'status'       => 'new',
            'submitted_at' => now(),
        ]);

        // Dashboard shows Recent Enquiries + sidebar link
        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Recent Enquiries')
            ->assertSee('Neha Menon')
            ->assertSee(route('admin.enquiries.index'), false);

        // Index page & search/status filter
        $this->actingAs($admin)
            ->get(route('admin.enquiries.index', ['status' => 'new', 'search' => 'Neha']))
            ->assertOk()
            ->assertSee('neha@example.com');

        // Show page
        $this->actingAs($admin)
            ->get(route('admin.enquiries.show', $enquiry))
            ->assertOk()
            ->assertSee('Interested in a monthly retainer.');

        // Update status
        $this->actingAs($admin)
            ->patch(route('admin.enquiries.status.update', $enquiry), ['status' => 'contacted'])
            ->assertRedirect();

        $this->assertDatabaseHas('enquiries', [
            'id'     => $enquiry->id,
            'status' => 'contacted',
        ]);

        // Delete enquiry
        $this->actingAs($admin)
            ->delete(route('admin.enquiries.destroy', $enquiry))
            ->assertRedirect(route('admin.enquiries.index'));

        $this->assertSame(0, Enquiry::count());
    }

    public function test_versioned_content_endpoints_are_accessible(): void
    {
        $this->getJson('/api/v1/services')->assertOk();
        $this->getJson('/api/v1/portfolios')->assertOk();
        $this->getJson('/api/v1/blogs')->assertOk();
        $this->getJson('/api/v1/blogs/categories')->assertOk();
        $this->getJson('/api/v1/blog/categories')->assertOk();
        $this->getJson('/api/v1/insights')->assertOk();
        $this->getJson('/api/v1/careers')->assertOk();
    }
}
