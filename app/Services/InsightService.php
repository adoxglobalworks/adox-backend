<?php

namespace App\Services;

use App\Models\Insight;
use App\Models\InsightCategory;
use App\Models\InsightRole;
use App\Models\InsightIndustry;
use App\Models\InsightTag;
use App\Traits\UploadAble;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class InsightService
{
    use UploadAble;

    /**
     * Retrieve paginated and filtered insights.
     * Caches query results.
     */
    public function getFilteredInsights(array $filters)
    {
        $cacheKey = 'insights_list_up' . md5(serialize($filters));

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($filters) {
            $query = Insight::published()->with(['categories', 'tags', 'industries', 'author']);

            if (!empty($filters['search'])) {
                $search = $filters['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('excerpt', 'like', "%{$search}%")
                      ->orWhere('content', 'like', "%{$search}%");
                });
            }

            if (!empty($filters['category'])) {
                $categorySlug = $filters['category'];
                $query->whereHas('categories', function ($q) use ($categorySlug) {
                    $q->where('slug', $categorySlug)->where('status', true);
                });
            }

            if (!empty($filters['role'])) {
                $roleId = $filters['role'];
                $query->whereHas('roles', function ($q) use ($roleId) {
                    $q->where('insight_roles.id', $roleId)->where('status', true);
                });
            }

            if (!empty($filters['industry'])) {
                $industrySlug = $filters['industry'];
                $query->whereHas('industries', function ($q) use ($industrySlug) {
                    $q->where('slug', $industrySlug)->where('status', true);
                });
            }

            if (!empty($filters['type'])) {
                $query->where('content_type', $filters['type']);
            } else {
                $query->where('content_type', '!=', 'News');
            }

            if (isset($filters['featured'])) {
                $query->where('is_featured', (bool)$filters['featured']);
            }

            $orderBy = $filters['order_by'] ?? 'published_at';
            $orderDir = $filters['order_dir'] ?? 'desc';
            $query->orderBy($orderBy, $orderDir);

            $limit = $filters['limit'] ?? 9;

            return $query->paginate($limit);
        });
    }

    /**
     * Retrieve related insights.
     */
    public function getRelatedInsights(Insight $insight, int $limit = 3, ?string $contentType = null)
    {
        $cacheKey = 'insights_related_' . $insight->id . '_' . $limit . '_' . ($contentType ?? 'all');

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($insight, $limit, $contentType) {
            $categoryIds = $insight->categories->pluck('id')->toArray();
            $tagIds = $insight->tags->pluck('id')->toArray();

            $query = Insight::published()
                ->where('id', '!=', $insight->id)
                ->where(function ($q) use ($categoryIds, $tagIds) {
                    $q->whereHas('categories', function ($qc) use ($categoryIds) {
                        $qc->whereIn('insight_categories.id', $categoryIds);
                    })->orWhereHas('tags', function ($qt) use ($tagIds) {
                        $qt->whereIn('insight_tags.id', $tagIds);
                    });
                });

            if ($contentType) {
                $query->where('content_type', $contentType);
            }

            return $query->with(['categories', 'author'])
                ->latest('published_at')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Retrieve featured categories (Featured Topics).
     */
    public function getFeaturedTopics()
    {
        return Cache::remember('insights_featured_topics', now()->addMinutes(1), function () {
            return InsightCategory::active()
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->get()
                ->each(function ($category) {
                    $category->append('image_url');
                });
        });
    }

    /**
     * Save (create or update) an Insight.
     */
    public function saveInsight(array $data, ?Insight $insight = null): Insight
    {
        $data['is_featured'] = (bool)($data['is_featured'] ?? false);

        if (isset($data['featured_image']) && $data['featured_image'] instanceof \Illuminate\Http\UploadedFile) {
            if ($insight && $insight->featured_image) {
                $this->deleteOne($insight->featured_image);
            }
            $data['featured_image'] = $this->uploadOne($data['featured_image'], 'insights');
        }

        // Handle OG image
        if (isset($data['og_image']) && $data['og_image'] instanceof \Illuminate\Http\UploadedFile) {
            if ($insight && $insight->og_image) {
                $this->deleteOne($insight->og_image);
            }
            $data['og_image'] = $this->uploadOne($data['og_image'], 'insights');
        }

        // Set default slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Auto-compute reading time if empty
        if (empty($data['reading_time'])) {
            $wordCount = str_word_count(strip_tags($data['content']));
            $minutes = ceil($wordCount / 200); // 200 words per minute average reading time
            $data['reading_time'] = "{$minutes} min read";
        }

        // Handle created_by
        if (!$insight && !isset($data['created_by'])) {
            $data['created_by'] = auth()->id();
        }

        // Decode schema_json string to array if provided
        if (isset($data['schema_json']) && is_string($data['schema_json'])) {
            $data['schema_json'] = json_decode($data['schema_json'], true);
        }

        if ($insight) {
            $insight->update($data);
        } else {
            $insight = Insight::create($data);
        }

        // Sync Relationships
        $insight->categories()->sync($data['categories'] ?? []);
        $insight->roles()->sync($data['roles'] ?? []);
        $insight->industries()->sync($data['industries'] ?? []);
        $insight->tags()->sync($data['tags'] ?? []);

        $this->purgeInsightsCache();

        return $insight;
    }

    /**
     * Delete an Insight.
     */
    public function deleteInsight(Insight $insight): void
    {
        if ($insight->featured_image) {
            $this->deleteOne($insight->featured_image);
        }
        if ($insight->og_image) {
            $this->deleteOne($insight->og_image);
        }

        $insight->delete();
        $this->purgeInsightsCache();
    }

    /**
     * Save Category.
     */
    public function saveCategory(array $data, ?InsightCategory $category = null): InsightCategory
    {
        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            if ($category && $category->image) {
                $this->deleteOne($category->image);
            }
            $data['image'] = $this->uploadOne($data['image'], 'insights/categories');
        }

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $data['is_featured'] = (bool)($data['is_featured'] ?? false);
        $data['status'] = (bool)($data['status'] ?? false);

        if ($category) {
            $category->update($data);
        } else {
            $category = InsightCategory::create($data);
        }

        $this->purgeInsightsCache();

        return $category;
    }

    /**
     * Save Role.
     */
    public function saveRole(array $data, ?InsightRole $role = null): InsightRole
    {
        if ($role) {
            $role->update($data);
        } else {
            $role = InsightRole::create($data);
        }

        $this->purgeInsightsCache();

        return $role;
    }

    /**
     * Save Industry.
     */
    public function saveIndustry(array $data, ?InsightIndustry $industry = null): InsightIndustry
    {
        // Handle Featured Image
        if (isset($data['featured_image']) && $data['featured_image'] instanceof \Illuminate\Http\UploadedFile) {
            if ($industry && $industry->featured_image) {
                $this->deleteOne('industries/' . $industry->featured_image);
            }
            $data['featured_image'] = $this->uploadOne($data['featured_image'], 'industries');
        }

        // Handle OG Image
        if (isset($data['og_image']) && $data['og_image'] instanceof \Illuminate\Http\UploadedFile) {
            if ($industry && $industry->og_image) {
                $this->deleteOne('industries/' . $industry->og_image);
            }
            $data['og_image'] = $this->uploadOne($data['og_image'], 'industries');
        }

        // Auto-generate slug
        if (empty($data['slug'])) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        }

        // Decode JSON fields
        $jsonFields = ['schema_json', 'challenges', 'insights_banner', 'solutions', 'leadership_message'];
        foreach ($jsonFields as $field) {
            if (isset($data[$field])) {
                if (is_string($data[$field]) && trim($data[$field]) !== '') {
                    $data[$field] = json_decode($data[$field], true);
                } else {
                    $data[$field] = null;
                }
            }
        }

        // Handle Insights Banner Image upload
        if (isset($data['insights_banner_image']) && $data['insights_banner_image'] instanceof \Illuminate\Http\UploadedFile) {
            $oldImage = $industry && isset($industry->insights_banner['featured_image']) ? $industry->insights_banner['featured_image'] : null;
            if ($oldImage) {
                $this->deleteOne('industries/' . $oldImage);
            }
            $uploadedFile = $this->uploadOne($data['insights_banner_image'], 'industries');
            
            $banner = $data['insights_banner'] ?? [];
            $banner['featured_image'] = $uploadedFile;
            $data['insights_banner'] = $banner;
        } else {
            // Retain the existing image if no new file is uploaded
            if ($industry && isset($industry->insights_banner['featured_image'])) {
                $banner = $data['insights_banner'] ?? [];
                if (!isset($banner['featured_image'])) {
                    $banner['featured_image'] = $industry->insights_banner['featured_image'];
                }
                $data['insights_banner'] = $banner;
            }
        }

        // Handle Leadership Message Image upload
        if (isset($data['leadership_message_image']) && $data['leadership_message_image'] instanceof \Illuminate\Http\UploadedFile) {
            $oldImage = $industry && isset($industry->leadership_message['background_image']) ? $industry->leadership_message['background_image'] : null;
            if ($oldImage) {
                $this->deleteOne('industries/' . $oldImage);
            }
            $uploadedFile = $this->uploadOne($data['leadership_message_image'], 'industries');
            
            $msg = $data['leadership_message'] ?? [];
            $msg['background_image'] = $uploadedFile;
            $data['leadership_message'] = $msg;
        } else {
            // Retain the existing image if no new file is uploaded
            if ($industry && isset($industry->leadership_message['background_image'])) {
                $msg = $data['leadership_message'] ?? [];
                if (!isset($msg['background_image'])) {
                    $msg['background_image'] = $industry->leadership_message['background_image'];
                }
                $data['leadership_message'] = $msg;
            }
        }

        // Explicitly format status checkbox
        $data['status'] = (bool)($data['status'] ?? false);

        if ($industry) {
            $industry->update($data);
        } else {
            $industry = InsightIndustry::create($data);
        }

        // Sync related insights
        $industry->insights()->sync($data['insights'] ?? []);

        $this->purgeInsightsCache();

        return $industry;
    }

    /**
     * Delete Industry.
     */
    public function deleteIndustry(InsightIndustry $industry): void
    {
        if ($industry->featured_image) {
            $this->deleteOne('industries/' . $industry->featured_image);
        }
        if ($industry->og_image) {
            $this->deleteOne('industries/' . $industry->og_image);
        }
        if ($industry->insights_banner && isset($industry->insights_banner['featured_image'])) {
            $this->deleteOne('industries/' . $industry->insights_banner['featured_image']);
        }
        if ($industry->leadership_message && isset($industry->leadership_message['background_image'])) {
            $this->deleteOne('industries/' . $industry->leadership_message['background_image']);
        }

        $industry->insights()->detach();
        $industry->delete();
        $this->purgeInsightsCache();
    }

    /**
     * Save Tag.
     */
    public function saveTag(array $data, ?InsightTag $tag = null): InsightTag
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        if ($tag) {
            $tag->update($data);
        } else {
            $tag = InsightTag::create($data);
        }

        $this->purgeInsightsCache();

        return $tag;
    }

    /**
     * Purge all Insights Cache keys.
     */
    public function purgeInsightsCache(): void
    {
        // For simplicity, we flush the cache to clear all lists and relationships
        Cache::flush();
    }
}
