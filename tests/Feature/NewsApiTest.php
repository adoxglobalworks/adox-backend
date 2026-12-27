<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Insight;
use App\Models\InsightCategory;
use App\Models\InsightTag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsApiTest extends TestCase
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
     * Test categories listing for News.
     */
    public function test_news_categories_api(): void
    {
        InsightCategory::create(['name' => 'Trade', 'slug' => 'trade', 'sort_order' => 2, 'status' => true]);
        InsightCategory::create(['name' => 'Logistics', 'slug' => 'logistics', 'sort_order' => 1, 'status' => true]);
        InsightCategory::create(['name' => 'Inactive Cat', 'slug' => 'inactive-cat', 'status' => false]);

        $response = $this->getJson('/api/news/categories');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.slug', 'logistics') // ordered by sort_order
            ->assertJsonPath('data.1.slug', 'trade');
    }

    /**
     * Test news list API.
     */
    public function test_news_api_listing(): void
    {
        $category = InsightCategory::create(['name' => 'Trade', 'slug' => 'trade', 'status' => true]);

        // News item
        $news = Insight::create([
            'title' => 'CRI Expands Operations',
            'slug' => 'cri-expands-operations',
            'content' => 'Sample news content',
            'content_type' => 'News',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'created_by' => $this->admin->id
        ]);
        $news->categories()->sync([$category->id]);

        // An insight post of type Article that shouldn't appear in News list
        $article = Insight::create([
            'title' => 'An Insight Article',
            'slug' => 'an-insight-article',
            'content' => 'Sample article content',
            'content_type' => 'Article',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'created_by' => $this->admin->id
        ]);

        $response = $this->getJson('/api/news');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'news' => [
                        'data',
                        'current_page',
                        'last_page'
                    ],
                    'featured',
                    'latest',
                    'categories'
                ]
            ]);

        // Check that only news item is returned in news list
        $newsData = $response->json('data.news.data');
        $this->assertCount(1, $newsData);
        $this->assertEquals('cri-expands-operations', $newsData[0]['slug']);
    }

    /**
     * Test single news details by slug and related news filter.
     */
    public function test_single_news_api_details(): void
    {
        $category = InsightCategory::create(['name' => 'Trade', 'slug' => 'trade', 'status' => true]);
        $tag = InsightTag::create(['name' => 'Compliance', 'slug' => 'compliance', 'status' => true]);

        $newsItem = Insight::create([
            'title' => 'Standard news article',
            'slug' => 'standard-news-article',
            'content' => 'Details here.',
            'content_type' => 'News',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'created_by' => $this->admin->id
        ]);
        $newsItem->categories()->sync([$category->id]);
        $newsItem->tags()->sync([$tag->id]);

        // A related news item
        $relatedNews = Insight::create([
            'title' => 'Related corporate news',
            'slug' => 'related-corporate-news',
            'content' => 'Related details.',
            'content_type' => 'News',
            'status' => 'published',
            'published_at' => now()->subHours(12),
            'created_by' => $this->admin->id
        ]);
        $relatedNews->categories()->sync([$category->id]);

        // A related article that shouldn't appear in related news
        $relatedArticle = Insight::create([
            'title' => 'Related Article',
            'slug' => 'related-article',
            'content' => 'Related article details.',
            'content_type' => 'Article',
            'status' => 'published',
            'published_at' => now()->subHours(6),
            'created_by' => $this->admin->id
        ]);
        $relatedArticle->categories()->sync([$category->id]);

        $response = $this->getJson('/api/news/standard-news-article');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.news.slug', 'standard-news-article')
            ->assertJsonCount(1, 'data.related')
            ->assertJsonPath('data.related.0.slug', 'related-corporate-news');
    }

    /**
     * Test single news details 404 for missing or non-news items.
     */
    public function test_single_news_api_not_found(): void
    {
        // 1. Missing slug
        $response1 = $this->getJson('/api/news/non-existent-slug');
        $response1->assertStatus(404)
            ->assertJsonPath('status', 'error');

        // 2. Existing slug but type is Article
        $article = Insight::create([
            'title' => 'An Insight Article',
            'slug' => 'an-insight-article',
            'content' => 'Sample article content',
            'content_type' => 'Article',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'created_by' => $this->admin->id
        ]);

        $response2 = $this->getJson('/api/news/an-insight-article');
        $response2->assertStatus(404);
    }
}
