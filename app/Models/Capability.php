<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Capability extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'main_heading',
        'overview',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'featured_image',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'canonical_url',
        'og_image',
        'schema_json',
        'status',
        'show_in_frontend',
        'capability_type',
        'sort_order'
    ];

    protected $casts = [
        'status' => 'boolean',
        'show_in_frontend' => 'boolean',
        'schema_json' => 'array',
    ];

    protected $appends = [
        'hero_image_url',
        'featured_image_url',
        'og_image_url',
        'url'
    ];

    public function getHeroImageUrlAttribute(): ?string
    {
        if (!$this->hero_image) {
            return null;
        }
        if (str_starts_with($this->hero_image, 'http://') || str_starts_with($this->hero_image, 'https://') || str_starts_with($this->hero_image, '/')) {
            return $this->hero_image;
        }
        return asset(Storage::url('capabilities/' . $this->hero_image));
    }

    public function getFeaturedImageUrlAttribute(): ?string
    {
        if (!$this->featured_image) {
            return null;
        }
        if (str_starts_with($this->featured_image, 'http://') || str_starts_with($this->featured_image, 'https://') || str_starts_with($this->featured_image, '/')) {
            return $this->featured_image;
        }
        return asset(Storage::url('capabilities/' . $this->featured_image));
    }

    public function getOgImageUrlAttribute(): ?string
    {
        if (!$this->og_image) {
            return null;
        }
        if (str_starts_with($this->og_image, 'http://') || str_starts_with($this->og_image, 'https://') || str_starts_with($this->og_image, '/')) {
            return $this->og_image;
        }
        return asset(Storage::url('capabilities/' . $this->og_image));
    }

    public function getUrlAttribute(): string
    {
        return '/ae-en/' . ($this->capability_type == 'Corporate' ? 'corporate-cover' : 'personal-cover') . '/' . $this->slug;
    }

    /**
     * Scope for active capabilities.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope for capabilities visible in frontend.
     */
    public function scopeShowInFrontend($query)
    {
        return $query->where('show_in_frontend', true);
    }

    /**
     * Challenges associated with the capability.
     */
    public function challenges(): HasMany
    {
        return $this->hasMany(CapabilityChallenge::class)->orderBy('sort_order');
    }

    /**
     * Features associated with the capability.
     */
    public function features(): HasMany
    {
        return $this->hasMany(CapabilityFeature::class)->orderBy('sort_order');
    }

    /**
     * Use Cases associated with the capability.
     */
    public function useCases(): HasMany
    {
        return $this->hasMany(CapabilityUseCase::class)->orderBy('sort_order');
    }

    /**
     * Process Steps (Approach) associated with the capability.
     */
    public function processSteps(): HasMany
    {
        return $this->hasMany(CapabilityProcessStep::class)->orderBy('sort_order');
    }

    /**
     * Benefits (Why Choose Us & Business Impact) associated with the capability.
     */
    public function benefits(): HasMany
    {
        return $this->hasMany(CapabilityBenefit::class)->orderBy('sort_order');
    }

    /**
     * Why Choose Us benefits.
     */
    public function whyChooseUs(): HasMany
    {
        return $this->hasMany(CapabilityBenefit::class)
            ->where('type', 'why_choose_us')
            ->orderBy('sort_order');
    }

    /**
     * Business Impact benefits.
     */
    public function businessImpacts(): HasMany
    {
        return $this->hasMany(CapabilityBenefit::class)
            ->where('type', 'business_impact')
            ->orderBy('sort_order');
    }

    /**
     * Content Blocks associated with the capability.
     */
    public function contentBlocks(): HasMany
    {
        return $this->hasMany(CapabilityContentBlock::class)->orderBy('sort_order');
    }

    /**
     * Quote associated with the capability.
     */
    public function quote(): HasOne
    {
        return $this->hasOne(CapabilityQuote::class);
    }

    /**
     * Contact CTA associated with the capability.
     */
    public function contactCta(): HasOne
    {
        return $this->hasOne(CapabilityContactCta::class);
    }

    /**
     * FAQs associated with the capability.
     */
    public function faqs(): HasMany
    {
        return $this->hasMany(CapabilityFaq::class)->orderBy('sort_order');
    }

    /**
     * Partners associated with the capability.
     */
    public function partners(): BelongsToMany
    {
        return $this->belongsToMany(Partner::class, 'capability_partner_relations')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }

    /**
     * Insights associated with the capability.
     */
    public function insights(): BelongsToMany
    {
        return $this->belongsToMany(Insight::class, 'capability_insight_relations')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }
}
