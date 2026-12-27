<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Models\User;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_seeder_populates_adox_categories(): void
    {
        $this->seed(PortfolioSeeder::class);

        $this->assertSame(5, PortfolioCategory::count());
        $this->assertDatabaseHas('portfolio_categories', ['slug' => 'social', 'name' => 'Social Media']);
        $this->assertDatabaseHas('portfolio_categories', ['slug' => 'web', 'name' => 'Websites']);
        $this->assertDatabaseHas('portfolio_categories', ['slug' => 'branding', 'name' => 'Branding']);
        $this->assertDatabaseHas('portfolio_categories', ['slug' => 'ads', 'name' => 'Ads']);
        $this->assertDatabaseHas('portfolio_categories', ['slug' => 'photo', 'name' => 'Photo & Video']);
    }

    public function test_admin_can_crud_portfolio_categories_and_portfolios_with_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        // Create category
        $this->actingAs($admin)
            ->post(route('admin.portfolio-categories.store'), [
                'name'       => 'Social Media',
                'slug'       => 'social',
                'sort_order' => 1,
                'status'     => 1,
            ])
            ->assertRedirect(route('admin.portfolio-categories.index'));

        $category = PortfolioCategory::where('slug', 'social')->firstOrFail();

        // Create portfolio with required image upload
        $image = UploadedFile::fake()->image('campaign.jpg', 640, 853);

        $this->actingAs($admin)
            ->post(route('admin.portfolios.store'), [
                'portfolio_category_id' => $category->id,
                'title'                 => 'Fragrance Campaign Creative',
                'client_name'           => 'Scent Factory',
                'image'                 => $image,
                'results_json'          => json_encode([['label' => 'ROAS', 'value' => '4.2x']]),
                'is_featured'           => 1,
                'status'                => 1,
            ])
            ->assertRedirect(route('admin.portfolios.index'));

        $portfolio = Portfolio::where('slug', 'fragrance-campaign-creative')->firstOrFail();
        $this->assertSame($category->id, $portfolio->portfolio_category_id);
        $this->assertSame('social', $portfolio->category);
        $this->assertNotNull($portfolio->image);
        Storage::disk('public')->assertExists('portfolios/' . $portfolio->image);

        // Index pages render cleanly
        $this->actingAs($admin)->get(route('admin.portfolio-categories.index'))->assertOk()->assertSee('Social Media');
        $this->actingAs($admin)->get(route('admin.portfolios.index'))->assertOk()->assertSee('Fragrance Campaign Creative');

        // API v1 endpoints return category + nested items + image_url
        $this->getJson('/api/v1/portfolio-categories')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'social')
            ->assertJsonCount(1, 'data.0.active_portfolios');

        $this->getJson('/api/v1/portfolio-categories/social')
            ->assertOk()
            ->assertJsonPath('data.name', 'Social Media');

        $this->getJson('/api/v1/portfolios?category=social')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.client_name', 'Scent Factory');

        $this->getJson('/api/v1/portfolios/fragrance-campaign-creative')
            ->assertOk()
            ->assertJsonPath('data.portfolio_category.slug', 'social')
            ->assertJsonPath('data.results.0.value', '4.2x');

        // Update portfolio (image optional on update)
        $this->actingAs($admin)
            ->put(route('admin.portfolios.update', $portfolio), [
                'portfolio_category_id' => $category->id,
                'title'                 => 'Fragrance Campaign v2',
                'status'                => 1,
            ])
            ->assertRedirect(route('admin.portfolios.index'));

        $this->assertDatabaseHas('portfolios', [
            'id'    => $portfolio->id,
            'title' => 'Fragrance Campaign v2',
        ]);

        // Delete portfolio & category
        $this->actingAs($admin)->delete(route('admin.portfolios.destroy', $portfolio))->assertRedirect();
        $this->actingAs($admin)->delete(route('admin.portfolio-categories.destroy', $category))->assertRedirect();

        $this->assertSame(0, Portfolio::count());
        $this->assertSame(0, PortfolioCategory::count());
    }
}
