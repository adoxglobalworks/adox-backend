<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Insight;
use App\Models\InsightCategory;
use App\Models\InsightRole;
use App\Models\InsightIndustry;
use App\Models\InsightTag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class InsightTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@example.com'
        ]);

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);
    }

    /**
     * Test the public Insights listing API.
     */
    public function test_public_insights_api_listing(): void
    {
        $category = InsightCategory::create(['name' => 'Trade', 'slug' => 'trade', 'status' => true]);
        
        $insight = Insight::create([
            'title' => 'Global Logistics Post',
            'slug' => 'global-logistics-post',
            'content' => 'Sample content here',
            'content_type' => 'Article',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'created_by' => $this->admin->id
        ]);
        
        $insight->categories()->sync([$category->id]);

        $response = $this->getJson('/api/insights');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'insights' => [
                        'data',
                        'current_page',
                        'last_page'
                    ],
                    'featured',
                    'latest',
                    'categories',
                    'roles',
                    'industries',
                    'tags'
                ]
            ]);
    }

    /**
     * Test a single Insight item API.
     */
    public function test_public_single_insight_api(): void
    {
        $insight = Insight::create([
            'title' => 'AI Corporate Strategy',
            'slug' => 'ai-corporate-strategy',
            'content' => 'Detailed AI corporate advisory systems.',
            'content_type' => 'Whitepaper',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'created_by' => $this->admin->id,
            'schema_json' => ['@type' => 'NewsArticle']
        ]);

        $response = $this->getJson('/api/insights/ai-corporate-strategy');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.insight.title', 'AI Corporate Strategy')
            ->assertJsonStructure([
                'status',
                'data' => [
                    'insight' => [
                        'id',
                        'title',
                        'slug',
                        'schema_json'
                    ],
                    'related'
                ]
            ]);
    }

    /**
     * Test the featured topics API.
     */
    public function test_public_featured_topics_api(): void
    {
        InsightCategory::create([
            'name' => 'Featured Topic',
            'slug' => 'featured-topic',
            'is_featured' => true,
            'status' => true
        ]);

        InsightCategory::create([
            'name' => 'Non-Featured Topic',
            'slug' => 'non-featured-topic',
            'is_featured' => false,
            'status' => true
        ]);

        $response = $this->getJson('/api/insights/featured-topics');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'featured-topic');
    }

    /**
     * Test backend admin Insight CRUD actions.
     */
    public function test_admin_insights_crud_actions(): void
    {
        $category = InsightCategory::create(['name' => 'Finance', 'slug' => 'finance', 'status' => true]);
        $tag = InsightTag::create(['name' => 'Compliance', 'slug' => 'compliance', 'status' => true]);

        // Access dashboard authenticated as admin
        $this->actingAs($this->admin);
        $this->withoutExceptionHandling();

        // Store
        $response = $this->post(route('admin.insights.articles.store'), [
            'title' => 'New Regulatory Standard',
            'content' => 'Detailed post contents about regulations.',
            'content_type' => 'Report',
            'status' => 'published',
            'published_at' => now()->format('Y-m-d\TH:i'),
            'categories' => [$category->id],
            'tags' => [$tag->id],
            'is_featured' => '1',
            'schema_json' => '{"@context":"https://schema.org"}'
        ]);

        $response->assertRedirect(route('admin.insights.articles.index'));
        $this->assertDatabaseHas('insights', [
            'title' => 'New Regulatory Standard',
            'content_type' => 'Report',
            'is_featured' => true
        ]);

        $insight = Insight::where('slug', 'new-regulatory-standard')->first();
        $this->assertNotNull($insight);
        $this->assertTrue($insight->categories->contains($category->id));
        $this->assertTrue($insight->tags->contains($tag->id));

        // Edit View
        $editResponse = $this->get(route('admin.insights.articles.edit', $insight->id));
        $editResponse->assertOk();

        // Update
        $updateResponse = $this->put(route('admin.insights.articles.update', $insight->id), [
            'title' => 'Updated Regulatory Standard',
            'content' => 'Updated content here.',
            'content_type' => 'Report',
            'status' => 'draft',
            'categories' => [],
            'tags' => []
        ]);

        $updateResponse->assertRedirect(route('admin.insights.articles.index'));
        $this->assertDatabaseHas('insights', [
            'id' => $insight->id,
            'title' => 'Updated Regulatory Standard',
            'status' => 'draft',
            'is_featured' => false
        ]);

        // Destroy
        $deleteResponse = $this->delete(route('admin.insights.articles.destroy', $insight->id));
        $deleteResponse->assertRedirect(route('admin.insights.articles.index'));
        
        $this->assertSoftDeleted('insights', [
            'id' => $insight->id
        ]);
    }

    /**
     * Test categories list API.
     */
    public function test_public_categories_api(): void
    {
        InsightCategory::create(['name' => 'Trade', 'slug' => 'trade', 'sort_order' => 2, 'status' => true]);
        InsightCategory::create(['name' => 'Logistics', 'slug' => 'logistics', 'sort_order' => 1, 'status' => true]);
        InsightCategory::create(['name' => 'Inactive Cat', 'slug' => 'inactive-cat', 'status' => false]);

        $response = $this->getJson('/api/insights/categories');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.slug', 'logistics') // ordered by sort_order
            ->assertJsonPath('data.1.slug', 'trade');
    }

    /**
     * Test industries list API.
     */
    public function test_public_industries_api(): void
    {
        InsightIndustry::create(['name' => 'Finance', 'slug' => 'finance', 'status' => true]);
        InsightIndustry::create(['name' => 'Energy', 'slug' => 'energy', 'status' => true]);
        InsightIndustry::create(['name' => 'Inactive Ind', 'slug' => 'inactive-ind', 'status' => false]);

        $response = $this->getJson('/api/insights/industries');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Energy') // ordered by name
            ->assertJsonPath('data.1.name', 'Finance');
    }

    /**
     * Test roles list API.
     */
    public function test_public_roles_api(): void
    {
        InsightRole::create(['name' => 'Manager', 'status' => true]);
        InsightRole::create(['name' => 'Broker', 'status' => true]);
        InsightRole::create(['name' => 'Inactive Rol', 'status' => false]);

        $response = $this->getJson('/api/insights/roles');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Broker') // ordered by name
            ->assertJsonPath('data.1.name', 'Manager');
    }

    /**
     * Test tags list API.
     */
    public function test_public_tags_api(): void
    {
        InsightTag::create(['name' => 'Safety', 'slug' => 'safety', 'status' => true]);
        InsightTag::create(['name' => 'Compliance', 'slug' => 'compliance', 'status' => true]);
        InsightTag::create(['name' => 'Inactive Tag', 'slug' => 'inactive-tag', 'status' => false]);

        $response = $this->getJson('/api/insights/tags');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Compliance') // ordered by name
            ->assertJsonPath('data.1.name', 'Safety');
    }

    /**
     * Test public industries frontend listing API.
     */
    public function test_public_enhanced_industries_api(): void
    {
        InsightIndustry::create(['name' => 'Tech', 'slug' => 'tech', 'sort_order' => 5, 'status' => true]);
        InsightIndustry::create(['name' => 'Finance', 'slug' => 'finance', 'sort_order' => 1, 'status' => true]);
        InsightIndustry::create(['name' => 'Inactive', 'slug' => 'inactive', 'sort_order' => 2, 'status' => false]);

        $response = $this->getJson('/api/industries');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'slug', 'description', 'featured_image', 'url']
                ]
            ])
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.slug', 'finance') // ordered by sort_order
            ->assertJsonPath('data.1.slug', 'tech');
    }

    /**
     * Test public industry detail page API and relation loading.
     */
    public function test_public_enhanced_industry_detail_api(): void
    {
        $industry = InsightIndustry::create([
            'name' => 'Healthcare',
            'slug' => 'healthcare',
            'description' => 'Medical tech risk insights',
            'status' => true,
            'meta_title' => 'Healthcare SEO'
        ]);

        $insight = Insight::create([
            'title' => 'Healthcare compliance audit',
            'slug' => 'healthcare-compliance-audit',
            'content' => 'Audit guidelines',
            'content_type' => 'Article',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'created_by' => $this->admin->id
        ]);

        $insight->industries()->sync([$industry->id]);

        $response = $this->getJson('/api/industries/healthcare');

        $response->assertStatus(200)
            ->assertJsonPath('industry.slug', 'healthcare')
            ->assertJsonPath('industry.seo.meta_title', 'Healthcare SEO')
            ->assertJsonCount(1, 'related_insights')
            ->assertJsonPath('related_insights.0.slug', 'healthcare-compliance-audit');
    }

    /**
     * Test admin enhanced industry CRUD operations.
     */
    public function test_admin_enhanced_industry_crud(): void
    {
        $insight = Insight::create([
            'title' => 'Sample Article',
            'slug' => 'sample-article',
            'content' => 'Content here',
            'content_type' => 'Article',
            'status' => 'published',
            'published_at' => now(),
            'created_by' => $this->admin->id
        ]);

        $this->actingAs($this->admin);

        // Store
        $response = $this->post(route('admin.insights.industries.store'), [
            'name' => 'New Logistics',
            'slug' => 'new-logistics',
            'description' => 'Detailed description about logistics',
            'short_description' => 'Short description about logistics',
            'sort_order' => 10,
            'status' => '1',
            'insights' => [$insight->id],
            'meta_title' => 'SEO Title',
            'challenges' => json_encode([['number' => '01', 'title' => 'C1']]),
            'insights_banner' => json_encode(['title' => 'B1']),
            'solutions' => json_encode(['title' => 'S1']),
            'leadership_message' => json_encode(['quote' => 'Q1']),
            'schema_json' => json_encode(['@type' => 'Service'])
        ]);

        $response->assertRedirect(route('admin.insights.industries.index'));
        $this->assertDatabaseHas('insight_industries', [
            'name' => 'New Logistics',
            'short_description' => 'Short description about logistics',
            'sort_order' => 10,
            'meta_title' => 'SEO Title'
        ]);

        $industry = InsightIndustry::where('slug', 'new-logistics')->first();
        $this->assertNotNull($industry);
        $this->assertTrue($industry->insights->contains($insight->id));
        $this->assertEquals([['number' => '01', 'title' => 'C1']], $industry->challenges);
        $this->assertEquals(['title' => 'B1'], $industry->insights_banner);
        $this->assertEquals(['title' => 'S1'], $industry->solutions);
        $this->assertEquals(['quote' => 'Q1'], $industry->leadership_message);
        $this->assertEquals(['@type' => 'Service'], $industry->schema_json);

        // Edit
        $editResponse = $this->get(route('admin.insights.industries.edit', $industry->id));
        $editResponse->assertOk();

        // Update
        $updateResponse = $this->put(route('admin.insights.industries.update', $industry->id), [
            'name' => 'Updated Logistics',
            'slug' => 'updated-logistics',
            'description' => 'Updated desc',
            'short_description' => 'Updated short desc',
            'sort_order' => 20,
            'status' => '0',
            'insights' => [],
            'challenges' => json_encode([['number' => '02', 'title' => 'C2']]),
            'insights_banner' => null,
            'solutions' => null,
            'leadership_message' => null,
            'schema_json' => null
        ]);

        $updateResponse->assertRedirect(route('admin.insights.industries.index'));
        $this->assertDatabaseHas('insight_industries', [
            'id' => $industry->id,
            'name' => 'Updated Logistics',
            'short_description' => 'Updated short desc',
            'status' => false
        ]);

        $industry->refresh();
        $this->assertCount(0, $industry->insights);
        $this->assertEquals([['number' => '02', 'title' => 'C2']], $industry->challenges);
        $this->assertNull($industry->insights_banner);
        $this->assertNull($industry->solutions);
        $this->assertNull($industry->leadership_message);
        $this->assertNull($industry->schema_json);

        // Delete
        $deleteResponse = $this->delete(route('admin.insights.industries.destroy', $industry->id));
        $deleteResponse->assertRedirect(route('admin.insights.industries.index'));

        $this->assertDatabaseMissing('insight_industries', [
            'id' => $industry->id
        ]);
    }

    /**
     * Test admin industry invalid JSON validation.
     */
    public function test_admin_industry_invalid_json_validation(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.insights.industries.store'), [
            'name' => 'Invalid Json Industry',
            'challenges' => 'invalid-json',
        ]);

        $response->assertSessionHasErrors(['challenges']);
    }

    /**
     * Test admin industry image uploads in JSON blocks.
     */
    public function test_admin_industry_json_image_uploads(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->actingAs($this->admin);

        $bannerImage = \Illuminate\Http\UploadedFile::fake()->image('banner.jpg');
        $leadershipImage = \Illuminate\Http\UploadedFile::fake()->image('leadership.jpg');

        $response = $this->post(route('admin.insights.industries.store'), [
            'name' => 'Uploaded Image Industry',
            'slug' => 'uploaded-image-industry',
            'insights_banner' => json_encode(['title' => 'Banner Header']),
            'leadership_message' => json_encode(['quote' => 'Leadership Quote']),
            'insights_banner_image' => $bannerImage,
            'leadership_message_image' => $leadershipImage,
            'status' => '1'
        ]);

        $response->assertRedirect(route('admin.insights.industries.index'));

        $industry = InsightIndustry::where('slug', 'uploaded-image-industry')->first();
        $this->assertNotNull($industry);
        
        $this->assertNotNull($industry->insights_banner['featured_image']);
        $this->assertNotNull($industry->leadership_message['background_image']);

        \Illuminate\Support\Facades\Storage::disk('public')->assertExists('industries/' . $industry->insights_banner['featured_image']);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists('industries/' . $industry->leadership_message['background_image']);

        // Verify API detail resource formats them as full URLs
        $apiResponse = $this->getJson('/api/industries/uploaded-image-industry');
        $apiResponse->assertStatus(200);
        $this->assertStringContainsString('storage/industries/' . $industry->insights_banner['featured_image'], $apiResponse->json('industry.insights_banner.featured_image'));
        $this->assertStringContainsString('storage/industries/' . $industry->leadership_message['background_image'], $apiResponse->json('industry.leadership_message.background_image'));

        // Delete should clean up files
        $bannerFile = $industry->insights_banner['featured_image'];
        $leadershipFile = $industry->leadership_message['background_image'];

        $this->delete(route('admin.insights.industries.destroy', $industry->id));

        \Illuminate\Support\Facades\Storage::disk('public')->assertMissing('industries/' . $bannerFile);
        \Illuminate\Support\Facades\Storage::disk('public')->assertMissing('industries/' . $leadershipFile);
    }
}

