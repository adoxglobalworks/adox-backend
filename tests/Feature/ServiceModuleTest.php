<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_seeder_populates_adox_categories_and_services(): void
    {
        $this->seed(ServiceSeeder::class);

        $this->assertSame(9, ServiceCategory::count());
        $this->assertSame(54, Service::count());

        $contentCategory = ServiceCategory::where('slug', 'content-marketing')->firstOrFail();

        $this->assertDatabaseHas('services', [
            'slug'                => 'content-strategy',
            'service_category_id' => $contentCategory->id,
        ]);
        $this->assertDatabaseHas('services', [
            'slug'                => 'web-content-creation',
            'service_category_id' => $contentCategory->id,
        ]);
    }

    public function test_service_categories_and_services_api_v1(): void
    {
        $this->seed(ServiceSeeder::class);

        $this->getJson('/api/v1/service-categories')
            ->assertOk()
            ->assertJsonCount(9, 'data');

        $this->getJson('/api/v1/service-categories/content-marketing')
            ->assertOk()
            ->assertJsonPath('data.name', 'Content Marketing')
            ->assertJsonCount(7, 'data.active_services');

        $this->getJson('/api/v1/services?category=content-marketing')
            ->assertOk()
            ->assertJsonCount(7, 'data');

        $this->getJson('/api/v1/services/content-strategy')
            ->assertOk()
            ->assertJsonPath('data.title', 'Content Strategy')
            ->assertJsonPath('data.service_category.slug', 'content-marketing')
            ->assertJsonCount(6, 'data.related_services');

        $this->getJson('/api/v1/service-categories/unknown-category')->assertNotFound();
    }

    public function test_admin_can_crud_service_categories_and_services(): void
    {
        $admin = User::factory()->create();

        // Create category
        $this->actingAs($admin)
            ->post(route('admin.service-categories.store'), [
                'name'       => 'Content',
                'slug'       => 'content',
                'sort_order' => 1,
                'status'     => 1,
            ])
            ->assertRedirect(route('admin.service-categories.index'));

        $category = ServiceCategory::where('slug', 'content')->firstOrFail();

        // Create service under category
        $this->actingAs($admin)
            ->post(route('admin.services.store'), [
                'service_category_id' => $category->id,
                'title'               => 'Content Strategy',
                'slug'                => 'content-strategy',
                'short_description'   => 'Editorial planning and content pillars.',
                'features_json'       => json_encode([['title' => 'Topic Research']]),
                'is_featured'         => 1,
                'status'              => 1,
            ])
            ->assertRedirect(route('admin.services.index'));

        $service = Service::where('slug', 'content-strategy')->firstOrFail();
        $this->assertSame($category->id, $service->service_category_id);
        $this->assertSame('content', $service->category);
        $this->assertSame([['title' => 'Topic Research']], $service->features);

        // Index pages render cleanly
        $this->actingAs($admin)->get(route('admin.service-categories.index'))->assertOk()->assertSee('Content');
        $this->actingAs($admin)->get(route('admin.services.index'))->assertOk()->assertSee('Content Strategy');

        // Update service
        $this->actingAs($admin)
            ->put(route('admin.services.update', $service), [
                'service_category_id' => $category->id,
                'title'               => 'Content Strategy & Planning',
                'status'              => 1,
            ])
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', [
            'id'    => $service->id,
            'title' => 'Content Strategy & Planning',
        ]);

        // Delete service & category
        $this->actingAs($admin)->delete(route('admin.services.destroy', $service))->assertRedirect();
        $this->actingAs($admin)->delete(route('admin.service-categories.destroy', $category))->assertRedirect();

        $this->assertSame(0, Service::count());
        $this->assertSame(0, ServiceCategory::count());
    }
}
