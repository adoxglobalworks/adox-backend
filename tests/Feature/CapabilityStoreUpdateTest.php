<?php

namespace Tests\Feature;

use App\Models\Capability;
use App\Models\CapabilityContactCta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CapabilityStoreUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_capability_can_be_stored_with_contact_cta(): void
    {
        $user = User::factory()->create();

        $data = [
            'name' => 'New Capability',
            'slug' => 'new-capability',
            'short_description' => 'Test short description',
            'main_heading' => 'Test Main Heading',
            'status' => 1,
            'capability_type' => 'Corporate',
            'sort_order' => 5,
            'contact_cta' => [
                'sub_heading' => 'Let\'s Get Started',
                'heading' => 'Get in touch today!',
                'description' => 'Contact our sales team for details.',
                'button_text' => 'Submit request',
                'button_url' => '/custom-contact',
            ]
        ];

        $response = $this->actingAs($user)->post(route('admin.capabilities.store'), $data);

        $response->assertRedirect(route('admin.capabilities.index'));
        $response->assertSessionHas('success');

        $capability = Capability::where('slug', 'new-capability')->first();
        $this->assertNotNull($capability);
        $this->assertEquals('New Capability', $capability->name);
        $this->assertEquals('Corporate', $capability->capability_type);

        $this->assertNotNull($capability->contactCta);
        $this->assertEquals('Let\'s Get Started', $capability->contactCta->sub_heading);
        $this->assertEquals('Get in touch today!', $capability->contactCta->heading);
        $this->assertEquals('Contact our sales team for details.', $capability->contactCta->description);
        $this->assertEquals('Submit request', $capability->contactCta->button_text);
        $this->assertEquals('/custom-contact', $capability->contactCta->button_url);
    }

    public function test_capability_can_be_updated_with_contact_cta(): void
    {
        $user = User::factory()->create();

        $capability = Capability::create([
            'name' => 'Original Capability',
            'slug' => 'original-capability',
            'status' => true,
            'capability_type' => 'Personal'
        ]);

        $contactCta = CapabilityContactCta::create([
            'capability_id' => $capability->id,
            'sub_heading' => 'Old Sub Heading',
            'heading' => 'Old Heading',
            'description' => 'Old Description',
            'button_text' => 'Old Button Text',
            'button_url' => 'Old Button URL'
        ]);

        $updateData = [
            'name' => 'Updated Capability Name',
            'slug' => 'original-capability', // Keep slug same
            'status' => 1,
            'capability_type' => 'Corporate',
            'contact_cta' => [
                'sub_heading' => 'New Sub Heading',
                'heading' => 'New Heading',
                'description' => 'New Description',
                'button_text' => 'New Button Text',
                'button_url' => 'New Button URL'
            ]
        ];

        $response = $this->actingAs($user)->put(route('admin.capabilities.update', $capability), $updateData);

        $response->assertRedirect(route('admin.capabilities.index'));
        $response->assertSessionHas('success');

        $capability->refresh();
        $this->assertEquals('Updated Capability Name', $capability->name);
        $this->assertEquals('Corporate', $capability->capability_type);

        $this->assertNotNull($capability->contactCta);
        $this->assertEquals('New Sub Heading', $capability->contactCta->sub_heading);
        $this->assertEquals('New Heading', $capability->contactCta->heading);
        $this->assertEquals('New Description', $capability->contactCta->description);
        $this->assertEquals('New Button Text', $capability->contactCta->button_text);
        $this->assertEquals('New Button URL', $capability->contactCta->button_url);
    }

    public function test_capability_can_be_updated_to_clear_contact_cta(): void
    {
        $user = User::factory()->create();

        $capability = Capability::create([
            'name' => 'Original Capability',
            'slug' => 'original-capability',
            'status' => true,
            'capability_type' => 'Corporate'
        ]);

        $contactCta = CapabilityContactCta::create([
            'capability_id' => $capability->id,
            'sub_heading' => 'Old Sub Heading',
            'heading' => 'Old Heading',
            'description' => 'Old Description',
            'button_text' => 'Old Button Text',
            'button_url' => 'Old Button URL'
        ]);

        $updateData = [
            'name' => 'Updated Capability Name',
            'slug' => 'original-capability',
            'status' => 1,
            'capability_type' => 'Personal',
            'contact_cta' => [
                'sub_heading' => '',
                'heading' => '',
                'description' => '',
                'button_text' => '',
                'button_url' => ''
            ]
        ];

        $response = $this->actingAs($user)->put(route('admin.capabilities.update', $capability), $updateData);

        $response->assertRedirect(route('admin.capabilities.index'));
        $capability->refresh();
        $this->assertEquals('Personal', $capability->capability_type);

        $this->assertNull($capability->contactCta);
    }

    public function test_api_returns_capability_with_contact_cta(): void
    {
        $capability = Capability::create([
            'name' => 'API Capability',
            'slug' => 'api-capability',
            'status' => true,
            'capability_type' => 'Corporate'
        ]);

        CapabilityContactCta::create([
            'capability_id' => $capability->id,
            'sub_heading' => 'API Sub Heading',
            'heading' => 'API Heading',
            'description' => 'API Description',
            'button_text' => 'API Button Text',
            'button_url' => 'API Button URL'
        ]);

        $response = $this->getJson('/api/capabilities/api-capability');

        $response->assertOk();
        $response->assertJsonStructure([
            'capability' => [
                'id',
                'name',
                'slug',
                'capability_type'
            ],
            'contact_cta' => [
                'sub_heading',
                'heading',
                'description',
                'button_text',
                'button_url'
            ]
        ]);

        $response->assertJsonFragment([
            'capability_type' => 'Corporate',
            'sub_heading' => 'API Sub Heading',
            'heading' => 'API Heading',
            'description' => 'API Description',
            'button_text' => 'API Button Text',
            'button_url' => 'API Button URL'
        ]);
    }

    public function test_capability_defaults_show_in_frontend_to_true(): void
    {
        $user = User::factory()->create();

        $data = [
            'name' => 'Default Frontend Capability',
            'slug' => 'default-frontend-capability',
            'status' => 1,
            'capability_type' => 'Corporate',
        ];

        $response = $this->actingAs($user)->post(route('admin.capabilities.store'), $data);

        $response->assertRedirect(route('admin.capabilities.index'));

        $capability = Capability::where('slug', 'default-frontend-capability')->first();
        $this->assertNotNull($capability);
        $this->assertTrue($capability->show_in_frontend);
    }

    public function test_capability_can_be_stored_and_updated_with_show_in_frontend_false(): void
    {
        $user = User::factory()->create();

        $data = [
            'name' => 'Hidden Frontend Capability',
            'slug' => 'hidden-frontend-capability',
            'status' => 1,
            'show_in_frontend' => 0,
            'capability_type' => 'Corporate',
        ];

        $response = $this->actingAs($user)->post(route('admin.capabilities.store'), $data);

        $response->assertRedirect(route('admin.capabilities.index'));

        $capability = Capability::where('slug', 'hidden-frontend-capability')->first();
        $this->assertNotNull($capability);
        $this->assertFalse($capability->show_in_frontend);

        // Update to show in frontend = 1
        $updateData = [
            'name' => 'Hidden Frontend Capability',
            'slug' => 'hidden-frontend-capability',
            'status' => 1,
            'show_in_frontend' => 1,
            'capability_type' => 'Corporate',
        ];

        $updateResponse = $this->actingAs($user)->put(route('admin.capabilities.update', $capability), $updateData);
        $updateResponse->assertRedirect(route('admin.capabilities.index'));

        $capability->refresh();
        $this->assertTrue($capability->show_in_frontend);
    }

    public function test_admin_capabilities_index_ajax_returns_show_in_frontend(): void
    {
        $user = User::factory()->create();

        Capability::create([
            'name' => 'Test Visible Cap',
            'slug' => 'test-visible-cap',
            'status' => true,
            'show_in_frontend' => true,
            'capability_type' => 'Corporate'
        ]);

        $response = $this->actingAs($user)->getJson(route('admin.capabilities.index'));

        $response->assertOk();
        $response->assertJsonFragment([
            'slug' => 'test-visible-cap',
            'show_in_frontend' => true,
        ]);
    }
}
