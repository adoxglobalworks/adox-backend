<?php

namespace Tests\Feature;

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
use App\Models\ContactSubmission;
use App\Mail\ContactSubmissionReceived;
use App\Mail\ContactSubmissionAutoReply;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactPageApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);
    }

    /**
     * Test GET /api/contact-page returns structure and content.
     */
    public function test_contact_page_api_returns_structured_data(): void
    {
        // 1. Create Page & Page Sections
        $page = Page::create([
            'page_key' => 'contact-us',
            'title'    => 'Contact Us',
            'slug'     => 'contact-us',
            'status'   => 'active',
        ]);

        $heroSection = PageSection::create([
            'page_id'      => $page->id,
            'section_key'  => 'hero',
            'section_name' => 'Hero Section',
            'sort_order'   => 1,
            'is_active'    => true
        ]);
        $heroSection->contents()->create(['field_name' => 'hero_title', 'field_value' => 'Get in Touch Title']);
        $heroSection->contents()->create(['field_name' => 'hero_subtitle', 'field_value' => 'Get in Touch Subtitle']);

        $ctaSection = PageSection::create([
            'page_id'      => $page->id,
            'section_key'  => 'cta',
            'section_name' => 'CTA Section',
            'sort_order'   => 2,
            'is_active'    => true
        ]);
        $ctaSection->contents()->create(['field_name' => 'title', 'field_value' => 'CTA Title']);

        // 2. Create Inquiry Types, Resources, Info
        ContactInquiryType::create(['title' => 'Inquiry A', 'sort_order' => 2, 'status' => true]);
        ContactInquiryType::create(['title' => 'Inquiry B', 'sort_order' => 1, 'status' => true]);
        ContactInquiryType::create(['title' => 'Inactive Inquiry', 'sort_order' => 3, 'status' => false]);

        ContactResource::create(['title' => 'Resource Doc', 'sort_order' => 1, 'status' => true]);
        
        ContactInformation::create([
            'office_name' => 'HQ Office',
            'office_address' => 'HQ Address',
            'status' => true,
            'sort_order' => 1
        ]);

        $response = $this->getJson('/api/contact-page');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'data' => [
                    'hero',
                    'inquiry_types',
                    'resources',
                    'contact_information',
                    'more_about_cri',
                    'cta'
                ]
            ]);

        $data = $response->json('data');
        $this->assertEquals('Get in Touch Title', $data['hero']['title']);
        $this->assertEquals('CTA Title', $data['cta']['title']);
        $this->assertCount(2, $data['inquiry_types']);
        // Verify sort order
        $this->assertEquals('Inquiry B', $data['inquiry_types'][0]['title']);
        $this->assertEquals('Inquiry A', $data['inquiry_types'][1]['title']);
    }

    /**
     * Test dropdown helper endpoints.
     */
    public function test_contact_dropdowns_apis(): void
    {
        // 1. Inquiry Types
        ContactInquiryType::create(['title' => 'Type B', 'sort_order' => 2, 'status' => true]);
        ContactInquiryType::create(['title' => 'Type A', 'sort_order' => 1, 'status' => true]);
        ContactInquiryType::create(['title' => 'Type Inactive', 'sort_order' => 3, 'status' => false]);

        // 2. Job Titles
        ContactJobTitle::create(['title' => 'Title B', 'sort_order' => 2, 'status' => true]);
        ContactJobTitle::create(['title' => 'Title A', 'sort_order' => 1, 'status' => true]);
        ContactJobTitle::create(['title' => 'Title Inactive', 'sort_order' => 3, 'status' => false]);

        // 3. Industries
        ContactIndustry::create(['name' => 'Industry B', 'sort_order' => 2, 'status' => true]);
        ContactIndustry::create(['name' => 'Industry A', 'sort_order' => 1, 'status' => true]);
        ContactIndustry::create(['name' => 'Industry Inactive', 'sort_order' => 3, 'status' => false]);

        // 4. Revenue Ranges
        ContactRevenueRange::create(['name' => 'Rev B', 'sort_order' => 2, 'status' => true]);
        ContactRevenueRange::create(['name' => 'Rev A', 'sort_order' => 1, 'status' => true]);
        ContactRevenueRange::create(['name' => 'Rev Inactive', 'sort_order' => 3, 'status' => false]);

        // 5. Employee Ranges
        ContactEmployeeRange::create(['name' => 'Emp B', 'sort_order' => 2, 'status' => true]);
        ContactEmployeeRange::create(['name' => 'Emp A', 'sort_order' => 1, 'status' => true]);
        ContactEmployeeRange::create(['name' => 'Emp Inactive', 'sort_order' => 3, 'status' => false]);

        // 6. Countries
        ContactCountry::create(['name' => 'Country B', 'phone_code' => '+971', 'sort_order' => 2, 'status' => true]);
        ContactCountry::create(['name' => 'Country A', 'phone_code' => '+1', 'sort_order' => 1, 'status' => true]);
        ContactCountry::create(['name' => 'Country Inactive', 'phone_code' => '+44', 'sort_order' => 3, 'status' => false]);

        // Assert Job Titles
        $this->getJson('/api/contact/job-titles')
            ->assertStatus(200)
            ->assertJsonPath('data.0.title', 'Title A')
            ->assertJsonPath('data.1.title', 'Title B')
            ->assertJsonCount(2, 'data');

        // Assert Industries
        $this->getJson('/api/contact/industries')
            ->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Industry A')
            ->assertJsonCount(2, 'data');

        // Assert Revenue Ranges
        $this->getJson('/api/contact/revenue-ranges')
            ->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Rev A')
            ->assertJsonCount(2, 'data');

        // Assert Employee Ranges
        $this->getJson('/api/contact/employee-ranges')
            ->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Emp A')
            ->assertJsonCount(2, 'data');

        // Assert Countries
        $this->getJson('/api/contact/countries')
            ->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Country A')
            ->assertJsonCount(2, 'data');

        // Assert Inquiry Types
        $this->getJson('/api/contact/inquiry-types')
            ->assertStatus(200)
            ->assertJsonPath('data.0.title', 'Type A')
            ->assertJsonCount(2, 'data');
    }

    /**
     * Test successful contact submission.
     */
    public function test_contact_submission_success(): void
    {
        Mail::fake();

        $inquiryType = ContactInquiryType::create(['title' => 'Quotes', 'sort_order' => 1, 'status' => true]);
        $country = ContactCountry::create(['name' => 'UAE', 'phone_code' => '+971', 'sort_order' => 1, 'status' => true]);
        $industry = ContactIndustry::create(['name' => 'Tech', 'sort_order' => 1, 'status' => true]);
        $revenue = ContactRevenueRange::create(['name' => '1M', 'sort_order' => 1, 'status' => true]);
        $employees = ContactEmployeeRange::create(['name' => '10', 'sort_order' => 1, 'status' => true]);

        $payload = [
            'inquiry_type_id'   => $inquiryType->id,
            'first_name'        => 'John',
            'last_name'         => 'Doe',
            'job_title'         => 'CTO',
            'business_email'    => 'john.doe@example.com',
            'country_id'        => $country->id,
            'phone_number'      => '+971501234567',
            'organization_name' => 'Test Corp',
            'industry_id'       => $industry->id,
            'annual_revenue_id' => $revenue->id,
            'employee_range_id' => $employees->id,
            'message'           => 'This is a test message.'
        ];

        $response = $this->postJson('/api/contact/submit', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure(['data' => ['id']]);

        // Check if database contains the submission
        $this->assertDatabaseHas('contact_submissions', [
            'first_name'     => 'John',
            'last_name'      => 'Doe',
            'business_email' => 'john.doe@example.com',
            'status'         => 'New'
        ]);

        // Check if mails were queued or sent
        Mail::assertSent(ContactSubmissionReceived::class, function ($mail) {
            return $mail->hasTo(config('mail.from.address') ?: 'admin@example.com');
        });

        Mail::assertSent(ContactSubmissionAutoReply::class, function ($mail) {
            return $mail->hasTo('john.doe@example.com');
        });
    }

    /**
     * Test contact submission validation failure.
     */
    public function test_contact_submission_validation_fails(): void
    {
        $response = $this->postJson('/api/contact/submit', [
            'first_name' => '', // Required
            'last_name' => 'Doe',
            'business_email' => 'invalid-email', // Needs valid email
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['first_name', 'business_email', 'inquiry_type_id', 'job_title', 'country_id', 'phone_number', 'organization_name', 'industry_id', 'annual_revenue_id', 'employee_range_id']);
    }
}
