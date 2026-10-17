<?php

namespace App\Services;

use App\Models\Capability;
use App\Models\CapabilityChallenge;
use App\Models\CapabilityFeature;
use App\Models\CapabilityUseCase;
use App\Models\CapabilityUseCaseItem;
use App\Models\CapabilityProcessStep;
use App\Models\CapabilityBenefit;
use App\Models\CapabilityContentBlock;
use App\Models\CapabilityQuote;
use App\Models\CapabilityContactCta;
use App\Models\CapabilityFaq;
use App\Models\Partner;
use App\Traits\UploadAble;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

class CapabilityService
{
    use UploadAble;

    /**
     * Get active capabilities list.
     */
    public function getActiveCapabilities(array $filters)
    {
        $cacheKey = 'capabilities_list_' . md5(serialize($filters));

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($filters) {
            $query = Capability::active()->showInFrontend();

            if (!empty($filters['type'])) {
                $query->where('capability_type', $filters['type']);
            }

            if (!empty($filters['search'])) {
                $search = $filters['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('short_description', 'like', "%{$search}%")
                      ->orWhere('main_heading', 'like', "%{$search}%")
                      ->orWhere('overview', 'like', "%{$search}%");
                });
            }

            $query->orderBy('sort_order', 'asc');

            $limit = $filters['limit'] ?? 10;
            return $query->paginate($limit);
        });
    }

    /**
     * Get capability detail by slug.
     */
    public function getCapabilityBySlug(string $slug)
    {
        $cacheKey = 'capability_detail_' . $slug;

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($slug) {
            return Capability::active()
                ->where('slug', $slug)
                ->with([
                    'challenges',
                    'features',
                    'useCases.items',
                    'processSteps',
                    'benefits',
                    'contentBlocks',
                    'quote',
                    'contactCta',
                    'faqs' => function($q) { $q->where('status', true); },
                    'partners',
                    'insights' => function($q) { $q->published(); }
                ])
                ->first();
        });
    }

    /**
     * Save (create or update) a Capability.
     */
    public function saveCapability(array $data, ?Capability $capability = null): Capability
    {
        return DB::transaction(function () use ($data, $capability) {
            // 1. Handle Capability Main Images
            if (isset($data['hero_image']) && $data['hero_image'] instanceof UploadedFile) {
                if ($capability && $capability->hero_image) {
                    $this->deleteOne('capabilities/' . $capability->hero_image);
                }
                $data['hero_image'] = $this->uploadOne($data['hero_image'], 'capabilities');
            }

            if (isset($data['featured_image']) && $data['featured_image'] instanceof UploadedFile) {
                if ($capability && $capability->featured_image) {
                    $this->deleteOne('capabilities/' . $capability->featured_image);
                }
                $data['featured_image'] = $this->uploadOne($data['featured_image'], 'capabilities');
            }

            if (isset($data['og_image']) && $data['og_image'] instanceof UploadedFile) {
                if ($capability && $capability->og_image) {
                    $this->deleteOne('capabilities/' . $capability->og_image);
                }
                $data['og_image'] = $this->uploadOne($data['og_image'], 'capabilities');
            }

            // Generate slug if blank
            if (empty($data['slug'])) {
                $data['slug'] = Str::slug($data['name']);
            }

            // Decode Schema JSON if present as string
            if (isset($data['schema_json']) && is_string($data['schema_json'])) {
                $data['schema_json'] = json_decode($data['schema_json'], true);
            }

            // Status checkbox standard check
            $data['status'] = (bool)($data['status'] ?? false);
            if (array_key_exists('show_in_frontend', $data)) {
                $data['show_in_frontend'] = (bool)$data['show_in_frontend'];
            } elseif (!$capability) {
                $data['show_in_frontend'] = true;
            }
            $data['sort_order'] = (int)($data['sort_order'] ?? 0);

            // Update or Create Capability
            if ($capability) {
                $capability->update($data);
            } else {
                $capability = Capability::create($data);
            }

            // 2. Sync Pivot Relations (Partners, Related Insights)
            $partnersWithSort = [];
            if (isset($data['partners']) && is_array($data['partners'])) {
                foreach ($data['partners'] as $index => $partnerId) {
                    $partnersWithSort[$partnerId] = ['sort_order' => $index + 1];
                }
            }
            $capability->partners()->sync($partnersWithSort);

            $insightsWithSort = [];
            if (isset($data['insights']) && is_array($data['insights'])) {
                foreach ($data['insights'] as $index => $insightId) {
                    $insightsWithSort[$insightId] = ['sort_order' => $index + 1];
                }
            }
            $capability->insights()->sync($insightsWithSort);

            // 3. Sync Challenges
            $this->syncChallenges($capability, $data['challenges'] ?? []);

            // 4. Sync Features
            $this->syncFeatures($capability, $data['features'] ?? []);

            // 5. Sync Use Cases (Nested CRUD)
            $this->syncUseCases($capability, $data['use_cases'] ?? []);

            // 6. Sync Approach Process Steps
            $this->syncProcessSteps($capability, $data['process_steps'] ?? []);

            // 7. Sync Benefits
            $this->syncBenefits($capability, $data['benefits'] ?? []);

            // 8. Sync Content Blocks
            $this->syncContentBlocks($capability, $data['content_blocks'] ?? []);

            // 9. Sync FAQs
            $this->syncFaqs($capability, $data['faqs'] ?? []);

            // 10. Sync Quote
            $this->syncQuote($capability, $data['quote'] ?? null);

            // 11. Sync Contact CTA
            $this->syncContactCta($capability, $data['contact_cta'] ?? null);

            // Clear cache
            $this->purgeCapabilitiesCache();

            return $capability;
        });
    }

    /**
     * Delete a Capability.
     */
    public function deleteCapability(Capability $capability): void
    {
        DB::transaction(function () use ($capability) {
            // Delete associated images
            if ($capability->hero_image) {
                $this->deleteOne('capabilities/' . $capability->hero_image);
            }
            if ($capability->featured_image) {
                $this->deleteOne('capabilities/' . $capability->featured_image);
            }
            if ($capability->og_image) {
                $this->deleteOne('capabilities/' . $capability->og_image);
            }

            // Delete content block images
            foreach ($capability->contentBlocks as $block) {
                if ($block->image) {
                    $this->deleteOne('capabilities/' . $block->image);
                }
            }

            // Delete quote image
            if ($capability->quote && $capability->quote->background_image) {
                $this->deleteOne('capabilities/' . $capability->quote->background_image);
            }

            // Pivot deletes are handled by cascadeOnDelete in migrations, but standard clean up
            $capability->partners()->detach();
            $capability->insights()->detach();

            $capability->delete();

            $this->purgeCapabilitiesCache();
        });
    }

    /**
     * Save/Create a Partner logo.
     */
    public function savePartner(array $data, ?Partner $partner = null): Partner
    {
        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
            if ($partner && $partner->logo) {
                $this->deleteOne('partners/' . $partner->logo);
            }
            $data['logo'] = $this->uploadOne($data['logo'], 'partners');
        }

        if ($partner) {
            $partner->update($data);
        } else {
            $partner = Partner::create($data);
        }

        $this->purgeCapabilitiesCache();
        return $partner;
    }

    /**
     * Purge all capability-related caches.
     */
    public function purgeCapabilitiesCache(): void
    {
        Cache::flush();
    }

    /* Private Helpers for nested syncs */

    private function syncChallenges(Capability $capability, array $challenges): void
    {
        $existingIds = $capability->challenges()->pluck('id')->toArray();
        $keepIds = [];

        foreach ($challenges as $index => $item) {
            if (empty($item['title'])) continue;

            $itemData = [
                'title'       => $item['title'],
                'description' => $item['description'] ?? null,
                'impact'      => $item['impact'] ?? null,
                'sort_order'  => (int)($item['sort_order'] ?? $index),
                'status'      => (bool)($item['status'] ?? true),
            ];

            if (!empty($item['id']) && in_array($item['id'], $existingIds)) {
                $challenge = CapabilityChallenge::findOrFail($item['id']);
                $challenge->update($itemData);
                $keepIds[] = $challenge->id;
            } else {
                $challenge = $capability->challenges()->create($itemData);
                $keepIds[] = $challenge->id;
            }
        }

        $deleteIds = array_diff($existingIds, $keepIds);
        if (!empty($deleteIds)) {
            CapabilityChallenge::destroy($deleteIds);
        }
    }

    private function syncFeatures(Capability $capability, array $features): void
    {
        $existingIds = $capability->features()->pluck('id')->toArray();
        $keepIds = [];

        foreach ($features as $index => $item) {
            if (empty($item['title'])) continue;

            $itemData = [
                'title'       => $item['title'],
                'description' => $item['description'] ?? null,
                'sort_order'  => (int)($item['sort_order'] ?? $index),
                'status'      => (bool)($item['status'] ?? true),
            ];

            if (!empty($item['id']) && in_array($item['id'], $existingIds)) {
                $feature = CapabilityFeature::findOrFail($item['id']);
                $feature->update($itemData);
                $keepIds[] = $feature->id;
            } else {
                $feature = $capability->features()->create($itemData);
                $keepIds[] = $feature->id;
            }
        }

        $deleteIds = array_diff($existingIds, $keepIds);
        if (!empty($deleteIds)) {
            CapabilityFeature::destroy($deleteIds);
        }
    }

    private function syncUseCases(Capability $capability, array $useCases): void
    {
        $existingIds = $capability->useCases()->pluck('id')->toArray();
        $keepIds = [];

        foreach ($useCases as $index => $uc) {
            if (empty($uc['title'])) continue;

            $ucData = [
                'title'      => $uc['title'],
                'sort_order' => (int)($uc['sort_order'] ?? $index),
            ];

            if (!empty($uc['id']) && in_array($uc['id'], $existingIds)) {
                $useCase = CapabilityUseCase::findOrFail($uc['id']);
                $useCase->update($ucData);
                $keepIds[] = $useCase->id;
            } else {
                $useCase = $capability->useCases()->create($ucData);
                $keepIds[] = $useCase->id;
            }

            // Sync Nested Use Case Items
            $existingItemIds = $useCase->items()->pluck('id')->toArray();
            $keepItemIds = [];

            $items = $uc['items'] ?? [];
            foreach ($items as $itemIndex => $item) {
                if (empty($item['title'])) continue;

                $itemData = [
                    'title'       => $item['title'],
                    'description' => $item['description'] ?? null,
                    'sort_order'  => (int)($item['sort_order'] ?? $itemIndex),
                ];

                if (!empty($item['id']) && in_array($item['id'], $existingItemIds)) {
                    $ucItem = CapabilityUseCaseItem::findOrFail($item['id']);
                    $ucItem->update($itemData);
                    $keepItemIds[] = $ucItem->id;
                } else {
                    $ucItem = $useCase->items()->create($itemData);
                    $keepItemIds[] = $ucItem->id;
                }
            }

            $deleteItemIds = array_diff($existingItemIds, $keepItemIds);
            if (!empty($deleteItemIds)) {
                CapabilityUseCaseItem::destroy($deleteItemIds);
            }
        }

        $deleteIds = array_diff($existingIds, $keepIds);
        if (!empty($deleteIds)) {
            CapabilityUseCase::destroy($deleteIds);
        }
    }

    private function syncProcessSteps(Capability $capability, array $steps): void
    {
        $existingIds = $capability->processSteps()->pluck('id')->toArray();
        $keepIds = [];

        foreach ($steps as $index => $item) {
            if (empty($item['title'])) continue;

            $itemData = [
                'icon'        => $item['icon'] ?? null,
                'title'       => $item['title'],
                'description' => $item['description'] ?? null,
                'sort_order'  => (int)($item['sort_order'] ?? $index),
            ];

            if (!empty($item['id']) && in_array($item['id'], $existingIds)) {
                $step = CapabilityProcessStep::findOrFail($item['id']);
                $step->update($itemData);
                $keepIds[] = $step->id;
            } else {
                $step = $capability->processSteps()->create($itemData);
                $keepIds[] = $step->id;
            }
        }

        $deleteIds = array_diff($existingIds, $keepIds);
        if (!empty($deleteIds)) {
            CapabilityProcessStep::destroy($deleteIds);
        }
    }

    private function syncBenefits(Capability $capability, array $benefits): void
    {
        $existingIds = $capability->benefits()->pluck('id')->toArray();
        $keepIds = [];

        foreach ($benefits as $index => $item) {
            if (empty($item['title']) || empty($item['type'])) continue;

            $itemData = [
                'type'        => $item['type'],
                'title'       => $item['title'],
                'description' => $item['description'] ?? null,
                'sort_order'  => (int)($item['sort_order'] ?? $index),
            ];

            if (!empty($item['id']) && in_array($item['id'], $existingIds)) {
                $benefit = CapabilityBenefit::findOrFail($item['id']);
                $benefit->update($itemData);
                $keepIds[] = $benefit->id;
            } else {
                $benefit = $capability->benefits()->create($itemData);
                $keepIds[] = $benefit->id;
            }
        }

        $deleteIds = array_diff($existingIds, $keepIds);
        if (!empty($deleteIds)) {
            CapabilityBenefit::destroy($deleteIds);
        }
    }

    private function syncContentBlocks(Capability $capability, array $blocks): void
    {
        $existingIds = $capability->contentBlocks()->pluck('id')->toArray();
        $keepIds = [];

        foreach ($blocks as $index => $item) {
            if (empty($item['section_key']) || empty($item['title'])) continue;

            $existingBlock = null;
            if (!empty($item['id']) && in_array($item['id'], $existingIds)) {
                $existingBlock = CapabilityContentBlock::findOrFail($item['id']);
            }

            // Handle Content Block Image
            $imagePath = $existingBlock ? $existingBlock->image : null;
            if (isset($item['image']) && $item['image'] instanceof UploadedFile) {
                if ($existingBlock && $existingBlock->image) {
                    $this->deleteOne('capabilities/' . $existingBlock->image);
                }
                $imagePath = $this->uploadOne($item['image'], 'capabilities');
            } elseif (isset($item['image_path_existing'])) {
                // To keep the image if it's already there
                $imagePath = $item['image_path_existing'];
            }

            $itemData = [
                'section_key' => $item['section_key'],
                'title'       => $item['title'],
                'content'     => $item['content'] ?? null,
                'image'       => $imagePath,
                'sort_order'  => (int)($item['sort_order'] ?? $index),
            ];

            if ($existingBlock) {
                $existingBlock->update($itemData);
                $keepIds[] = $existingBlock->id;
            } else {
                $block = $capability->contentBlocks()->create($itemData);
                $keepIds[] = $block->id;
            }
        }

        $deleteIds = array_diff($existingIds, $keepIds);
        foreach ($deleteIds as $delId) {
            $block = CapabilityContentBlock::find($delId);
            if ($block && $block->image) {
                $this->deleteOne('capabilities/' . $block->image);
            }
            if ($block) {
                $block->delete();
            }
        }
    }

    private function syncFaqs(Capability $capability, array $faqs): void
    {
        $existingIds = $capability->faqs()->pluck('id')->toArray();
        $keepIds = [];

        foreach ($faqs as $index => $item) {
            if (empty($item['question']) || empty($item['answer'])) continue;

            $itemData = [
                'question'   => $item['question'],
                'answer'     => $item['answer'],
                'sort_order' => (int)($item['sort_order'] ?? $index),
                'status'     => (bool)($item['status'] ?? true),
            ];

            if (!empty($item['id']) && in_array($item['id'], $existingIds)) {
                $faq = CapabilityFaq::findOrFail($item['id']);
                $faq->update($itemData);
                $keepIds[] = $faq->id;
            } else {
                $faq = $capability->faqs()->create($itemData);
                $keepIds[] = $faq->id;
            }
        }

        $deleteIds = array_diff($existingIds, $keepIds);
        if (!empty($deleteIds)) {
            CapabilityFaq::destroy($deleteIds);
        }
    }

    private function syncQuote(Capability $capability, ?array $quoteData): void
    {
        if (empty($quoteData) || empty($quoteData['quote'])) {
            if ($capability->quote) {
                if ($capability->quote->background_image) {
                    $this->deleteOne('capabilities/' . $capability->quote->background_image);
                }
                $capability->quote->delete();
            }
            return;
        }

        $existingQuote = $capability->quote;
        $imagePath = $existingQuote ? $existingQuote->background_image : null;

        if (isset($quoteData['background_image']) && $quoteData['background_image'] instanceof UploadedFile) {
            if ($existingQuote && $existingQuote->background_image) {
                $this->deleteOne('capabilities/' . $existingQuote->background_image);
            }
            $imagePath = $this->uploadOne($quoteData['background_image'], 'capabilities');
        } elseif (isset($quoteData['background_image_existing'])) {
            $imagePath = $quoteData['background_image_existing'];
        }

        $quoteFields = [
            'quote'            => $quoteData['quote'],
            'author_name'      => $quoteData['author_name'] ?? '',
            'designation'      => $quoteData['designation'] ?? '',
            'background_image' => $imagePath,
        ];

        if ($existingQuote) {
            $existingQuote->update($quoteFields);
        } else {
            $capability->quote()->create($quoteFields);
        }
    }

    private function syncContactCta(Capability $capability, ?array $contactCtaData): void
    {
        if (empty($contactCtaData) || (empty($contactCtaData['sub_heading']) && empty($contactCtaData['heading']) && empty($contactCtaData['description']) && empty($contactCtaData['button_text']) && empty($contactCtaData['button_url']))) {
            if ($capability->contactCta) {
                $capability->contactCta->delete();
            }
            return;
        }

        $fields = [
            'sub_heading' => $contactCtaData['sub_heading'] ?? null,
            'heading'     => $contactCtaData['heading'] ?? null,
            'description' => $contactCtaData['description'] ?? null,
            'button_text' => $contactCtaData['button_text'] ?? null,
            'button_url'  => $contactCtaData['button_url'] ?? null,
        ];

        $existingContactCta = $capability->contactCta;

        if ($existingContactCta) {
            $existingContactCta->update($fields);
        } else {
            $capability->contactCta()->create($fields);
        }
    }

    /**
     * Clone a Capability and all of its relations, including physically copying images.
     */
    public function cloneCapability(Capability $capability): Capability
    {
        return DB::transaction(function () use ($capability) {
            // 1. Replicate the main Capability
            $newCapability = $capability->replicate();
            
            // Generate unique slug
            $baseSlug = $capability->slug;
            $slug = $baseSlug . '-copy';
            $count = 1;
            while (Capability::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-copy-' . $count;
                $count++;
            }
            
            $newCapability->slug = $slug;
            $newCapability->name = $capability->name . ' (Copy)';
            $newCapability->status = false; // Disable copied by default for review

            // Copy hero_image physically if exists
            if ($capability->hero_image && \Illuminate\Support\Facades\Storage::disk('public')->exists('capabilities/' . $capability->hero_image)) {
                $ext = pathinfo($capability->hero_image, PATHINFO_EXTENSION);
                $newHeroImage = Str::random(25) . '.' . $ext;
                \Illuminate\Support\Facades\Storage::disk('public')->copy('capabilities/' . $capability->hero_image, 'capabilities/' . $newHeroImage);
                $newCapability->hero_image = $newHeroImage;
            }

            // Copy featured_image physically if exists
            if ($capability->featured_image && \Illuminate\Support\Facades\Storage::disk('public')->exists('capabilities/' . $capability->featured_image)) {
                $ext = pathinfo($capability->featured_image, PATHINFO_EXTENSION);
                $newFeaturedImage = Str::random(25) . '.' . $ext;
                \Illuminate\Support\Facades\Storage::disk('public')->copy('capabilities/' . $capability->featured_image, 'capabilities/' . $newFeaturedImage);
                $newCapability->featured_image = $newFeaturedImage;
            }

            // Copy og_image physically if exists
            if ($capability->og_image && \Illuminate\Support\Facades\Storage::disk('public')->exists('capabilities/' . $capability->og_image)) {
                $ext = pathinfo($capability->og_image, PATHINFO_EXTENSION);
                $newOgImage = Str::random(25) . '.' . $ext;
                \Illuminate\Support\Facades\Storage::disk('public')->copy('capabilities/' . $capability->og_image, 'capabilities/' . $newOgImage);
                $newCapability->og_image = $newOgImage;
            }

            $newCapability->save();

            // 2. Clone challenges
            foreach ($capability->challenges as $challenge) {
                $newChallenge = $challenge->replicate();
                $newChallenge->capability_id = $newCapability->id;
                $newChallenge->save();
            }

            // 3. Clone features
            foreach ($capability->features as $feature) {
                $newFeature = $feature->replicate();
                $newFeature->capability_id = $newCapability->id;
                $newFeature->save();
            }

            // 4. Clone useCases and useCaseItems
            foreach ($capability->useCases as $useCase) {
                $newUseCase = $useCase->replicate();
                $newUseCase->capability_id = $newCapability->id;
                $newUseCase->save();

                foreach ($useCase->items as $item) {
                    $newItem = $item->replicate();
                    $newItem->use_case_id = $newUseCase->id;
                    $newItem->save();
                }
            }

            // 5. Clone processSteps
            foreach ($capability->processSteps as $step) {
                $newStep = $step->replicate();
                $newStep->capability_id = $newCapability->id;
                $newStep->save();
            }

            // 6. Clone benefits
            foreach ($capability->benefits as $benefit) {
                $newBenefit = $benefit->replicate();
                $newBenefit->capability_id = $newCapability->id;
                $newBenefit->save();
            }

            // 7. Clone contentBlocks
            foreach ($capability->contentBlocks as $block) {
                $newBlock = $block->replicate();
                $newBlock->capability_id = $newCapability->id;
                
                // Copy block image physically if exists
                if ($block->image && \Illuminate\Support\Facades\Storage::disk('public')->exists('capabilities/' . $block->image)) {
                    $ext = pathinfo($block->image, PATHINFO_EXTENSION);
                    $newBlockImage = Str::random(25) . '.' . $ext;
                    \Illuminate\Support\Facades\Storage::disk('public')->copy('capabilities/' . $block->image, 'capabilities/' . $newBlockImage);
                    $newBlock->image = $newBlockImage;
                }
                
                $newBlock->save();
            }

            // 8. Clone quote
            if ($capability->quote) {
                $newQuote = $capability->quote->replicate();
                $newQuote->capability_id = $newCapability->id;
                
                // Copy quote bg image physically if exists
                if ($capability->quote->background_image && \Illuminate\Support\Facades\Storage::disk('public')->exists('capabilities/' . $capability->quote->background_image)) {
                    $ext = pathinfo($capability->quote->background_image, PATHINFO_EXTENSION);
                    $newQuoteImage = Str::random(25) . '.' . $ext;
                    \Illuminate\Support\Facades\Storage::disk('public')->copy('capabilities/' . $capability->quote->background_image, 'capabilities/' . $newQuoteImage);
                    $newQuote->background_image = $newQuoteImage;
                }
                
                $newQuote->save();
            }

            // Clone contactCta
            if ($capability->contactCta) {
                $newContactCta = $capability->contactCta->replicate();
                $newContactCta->capability_id = $newCapability->id;
                $newContactCta->save();
            }

            // 9. Clone faqs
            foreach ($capability->faqs as $faq) {
                $newFaq = $faq->replicate();
                $newFaq->capability_id = $newCapability->id;
                $newFaq->save();
            }

            // 10. Clone partner pivots
            $partnersData = [];
            foreach ($capability->partners as $partner) {
                $partnersData[$partner->id] = ['sort_order' => $partner->pivot->sort_order];
            }
            if (!empty($partnersData)) {
                $newCapability->partners()->sync($partnersData);
            }

            // 11. Clone insight pivots
            $insightsData = [];
            foreach ($capability->insights as $insight) {
                $insightsData[$insight->id] = ['sort_order' => $insight->pivot->sort_order];
            }
            if (!empty($insightsData)) {
                $newCapability->insights()->sync($insightsData);
            }

            // Clear cache
            $this->purgeCapabilitiesCache();

            return $newCapability;
        });
    }
}

