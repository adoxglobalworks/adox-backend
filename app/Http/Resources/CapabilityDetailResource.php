<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CapabilityDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'capability' => [
                'id'             => $this->id,
                'name'           => $this->name,
                'slug'           => $this->slug,
                'hero_title'     => $this->hero_title,
                'hero_subtitle'  => $this->hero_subtitle,
                'hero_image'     => $this->hero_image_url,
                'featured_image' => $this->featured_image_url,
                'short_description' => $this->short_description,
                'main_heading'      => $this->main_heading,
                'overview'       => $this->overview,
                'capability_type'   => $this->capability_type,
                'show_in_frontend'  => (bool)$this->show_in_frontend,
            ],
            
            'challenges' => CapabilityChallengeResource::collection($this->challenges),
            
            'features' => CapabilityFeatureResource::collection($this->features),
            
            'use_cases' => CapabilityUseCaseResource::collection($this->useCases),
            
            'approach_steps' => $this->processSteps->map(function ($step) {
                return [
                    'icon'        => $step->icon,
                    'title'       => $step->title,
                    'description' => $step->description,
                    'sort_order'  => $step->sort_order,
                ];
            })->toArray(),
            
            'why_choose_us' => $this->whyChooseUs->map(function ($benefit) {
                return [
                    'title'       => $benefit->title,
                    'description' => $benefit->description,
                    'sort_order'  => $benefit->sort_order,
                ];
            })->toArray(),
            
            'business_impacts' => $this->businessImpacts->map(function ($benefit) {
                return [
                    'title'       => $benefit->title,
                    'description' => $benefit->description,
                    'sort_order'  => $benefit->sort_order,
                ];
            })->toArray(),
            
            'content_blocks' => $this->contentBlocks->map(function ($block) {
                return [
                    'section_key' => $block->section_key,
                    'title'       => $block->title,
                    'content'     => $block->content,
                    'image'       => $block->image_url,
                    'sort_order'  => $block->sort_order,
                ];
            })->toArray(),
            
            'partners' => $this->partners->map(function ($partner) {
                return [
                    'id'   => $partner->id,
                    'name' => $partner->name,
                    'logo' => $partner->logo_url,
                ];
            })->toArray(),
            
            'related_insights' => $this->insights->map(function ($insight) {
                return [
                    'id'             => $insight->id,
                    'title'          => $insight->title,
                    'slug'           => $insight->slug,
                    'excerpt'        => $insight->excerpt,
                    'featured_image' => $insight->image_url,
                    'content_type'   => $insight->content_type,
                ];
            })->toArray(),
            
            'faqs' => CapabilityFaqResource::collection($this->faqs),
            
            'quote' => $this->quote ? [
                'quote'            => $this->quote->quote,
                'author'           => $this->quote->author_name,
                'designation'      => $this->quote->designation,
                'background_image' => $this->quote->background_image_url,
            ] : null,

            'contact_cta' => $this->contactCta ? [
                'sub_heading' => $this->contactCta->sub_heading,
                'heading'     => $this->contactCta->heading,
                'description' => $this->contactCta->description,
                'button_text' => $this->contactCta->button_text,
                'button_url'  => $this->contactCta->button_url,
            ] : null,
            
            'seo' => [
                'title'       => $this->seo_title ?? $this->name,
                'description' => $this->seo_description,
                'keywords'    => $this->seo_keywords,
                'canonical_url' => $this->canonical_url,
                'schema_json' => $this->schema_json,
                
            ]
        ];
    }
}
