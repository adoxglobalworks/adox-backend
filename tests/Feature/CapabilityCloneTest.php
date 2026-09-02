<?php

namespace Tests\Feature;

use App\Models\Capability;
use App\Models\CapabilityChallenge;
use App\Models\CapabilityFeature;
use App\Models\CapabilityUseCase;
use App\Models\CapabilityUseCaseItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CapabilityCloneTest extends TestCase
{
    use RefreshDatabase;

    public function test_capability_can_be_cloned_with_relations(): void
    {
        $user = User::factory()->create();

        // 1. Create a Capability with relations
        $capability = Capability::create([
            'name' => 'Original Capability',
            'slug' => 'original-capability',
            'short_description' => 'Short desc',
            'main_heading' => 'Original Main Heading',
            'status' => true,
            'capability_type' => 'Corporate',
            'sort_order' => 1
        ]);

        $challenge = CapabilityChallenge::create([
            'capability_id' => $capability->id,
            'title' => 'Challenge 1',
            'description' => 'Challenge Desc',
            'sort_order' => 1,
            'status' => true
        ]);

        $feature = CapabilityFeature::create([
            'capability_id' => $capability->id,
            'title' => 'Feature 1',
            'description' => 'Feature Desc',
            'sort_order' => 1,
            'status' => true
        ]);

        $useCase = CapabilityUseCase::create([
            'capability_id' => $capability->id,
            'title' => 'UseCase 1',
            'sort_order' => 1
        ]);

        $useCaseItem = CapabilityUseCaseItem::create([
            'use_case_id' => $useCase->id,
            'title' => 'UseCase Item 1',
            'description' => 'Item Desc',
            'sort_order' => 1
        ]);

        $contactCta = \App\Models\CapabilityContactCta::create([
            'capability_id' => $capability->id,
            'sub_heading' => 'Sub Heading',
            'heading' => 'Heading',
            'description' => 'Description',
            'button_text' => 'Button Text',
            'button_url' => 'Button URL',
        ]);

        // 2. Post to Clone Route
        $response = $this->actingAs($user)->post(route('admin.capabilities.clone', $capability));

        $response->assertRedirect(route('admin.capabilities.index'));
        $response->assertSessionHas('success');

        // 3. Verify Capability clone exists
        $cloned = Capability::where('slug', 'original-capability-copy')->first();
        $this->assertNotNull($cloned);
        $this->assertEquals('Original Capability (Copy)', $cloned->name);
        $this->assertEquals('Original Main Heading', $cloned->main_heading);
        $this->assertEquals('Corporate', $cloned->capability_type);
        $this->assertFalse($cloned->status); // Copied is inactive by default

        // 4. Verify relations cloned
        $this->assertCount(1, $cloned->challenges);
        $this->assertEquals('Challenge 1', $cloned->challenges->first()->title);

        $this->assertCount(1, $cloned->features);
        $this->assertEquals('Feature 1', $cloned->features->first()->title);

        $this->assertCount(1, $cloned->useCases);
        $this->assertEquals('UseCase 1', $cloned->useCases->first()->title);

        $this->assertCount(1, $cloned->useCases->first()->items);
        $this->assertEquals('UseCase Item 1', $cloned->useCases->first()->items->first()->title);

        $this->assertNotNull($cloned->contactCta);
        $this->assertEquals('Sub Heading', $cloned->contactCta->sub_heading);
        $this->assertEquals('Heading', $cloned->contactCta->heading);
        $this->assertEquals('Description', $cloned->contactCta->description);
        $this->assertEquals('Button Text', $cloned->contactCta->button_text);
        $this->assertEquals('Button URL', $cloned->contactCta->button_url);
    }
}
