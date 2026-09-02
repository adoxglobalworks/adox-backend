<?php

namespace App\Services;

use App\Models\Career;
use App\Models\CareerCategory;
use App\Models\CareerResource;
use App\Models\CareerContactInformation;
use App\Models\CareerBanner;
use App\Models\CareerBannerGallery;
use App\Models\CareerApplication;
use App\Traits\UploadAble;
use App\Mail\CareerApplicationReceived;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

class CareerService
{
    use UploadAble;

    /**
     * Get filtered and paginated active job posts.
     */
    public function getFilteredJobs(array $filters)
    {
        $cacheKey = 'careers_jobs_list_' . md5(serialize($filters));

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($filters) {
            $query = Career::active()->with('category');

            if (!empty($filters['search'])) {
                $search = $filters['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('short_description', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%")
                      ->orWhere('department', 'like', "%{$search}%");
                });
            }

            if (!empty($filters['category'])) {
                $categorySlug = $filters['category'];
                $query->whereHas('category', function ($q) use ($categorySlug) {
                    $q->where('slug', $categorySlug)->where('status', true);
                });
            }

            $query->orderBy('sort_order', 'asc')->orderBy('published_at', 'desc');

            $limit = $filters['limit'] ?? 10;
            return $query->paginate($limit);
        });
    }

    /**
     * Get active sidebar resources.
     */
    public function getSidebarResources()
    {
        return Cache::remember('careers_sidebar_resources', now()->addHours(24), function () {
            return CareerResource::active()->get();
        });
    }

    /**
     * Get single active contact office details.
     */
    public function getActiveContactInfo()
    {
        return Cache::remember('careers_active_contact', now()->addHours(24), function () {
            return CareerContactInformation::active()->orderBy('sort_order')->first();
        });
    }

    /**
     * Get active promotional career banner with slide gallery.
     */
    public function getActivePromoBanner()
    {
        return Cache::remember('careers_active_banner', now()->addHours(24), function () {
            return CareerBanner::active()->with('gallery')->first();
        });
    }

    /**
     * Get active career categories.
     */
    public function getActiveCategories()
    {
        return Cache::remember('careers_active_categories', now()->addHours(24), function () {
            return CareerCategory::active()->orderBy('sort_order')->get();
        });
    }

    /**
     * Save (create or update) a Job Post.
     */
    public function saveJobPost(array $data, ?Career $job = null): Career
    {
        if (isset($data['featured_image']) && $data['featured_image'] instanceof UploadedFile) {
            if ($job && $job->featured_image) {
                $this->deleteOne('careers/' . $job->featured_image);
            }
            $data['featured_image'] = $this->uploadOne($data['featured_image'], 'careers');
        }

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Set published date dynamically if published status is selected
        if (($data['status'] ?? 'Draft') === 'Published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($job) {
            $job->update($data);
        } else {
            $job = Career::create($data);
        }

        $this->purgeCareersCache();
        return $job;
    }

    /**
     * Save Job Category.
     */
    public function saveCategory(array $data, ?CareerCategory $category = null): CareerCategory
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $data['status'] = (bool)($data['status'] ?? false);

        if ($category) {
            $category->update($data);
        } else {
            $category = CareerCategory::create($data);
        }

        $this->purgeCareersCache();
        return $category;
    }

    /**
     * Save Sidebar Resource.
     */
    public function saveResource(array $data, ?CareerResource $resource = null): CareerResource
    {
        $data['status'] = (bool)($data['status'] ?? false);

        if ($resource) {
            $resource->update($data);
        } else {
            $resource = CareerResource::create($data);
        }

        $this->purgeCareersCache();
        return $resource;
    }

    /**
     * Save Office Contact Information.
     * Enforces the 'only one active contact record' rule.
     */
    public function saveContactInfo(array $data, ?CareerContactInformation $contact = null): CareerContactInformation
    {
        $data['status'] = (bool)($data['status'] ?? false);

        return DB::transaction(function () use ($data, $contact) {
            if ($contact) {
                $contact->update($data);
            } else {
                $contact = CareerContactInformation::create($data);
            }

            // Enforce single active record: if this record is active, deactivate others
            if ($contact->status === true) {
                CareerContactInformation::where('id', '!=', $contact->id)->update(['status' => false]);
            }

            $this->purgeCareersCache();
            return $contact;
        });
    }

    /**
     * Save Career Promotion Banner.
     */
    public function saveCareerBanner(array $data, ?CareerBanner $banner = null): CareerBanner
    {
        $data['status'] = (bool)($data['status'] ?? false);

        if (isset($data['featured_image']) && $data['featured_image'] instanceof UploadedFile) {
            if ($banner && $banner->featured_image) {
                $this->deleteOne('careers/' . $banner->featured_image);
            }
            $data['featured_image'] = $this->uploadOne($data['featured_image'], 'careers');
        }

        return DB::transaction(function () use ($data, $banner) {
            if ($banner) {
                $banner->update($data);
            } else {
                $banner = CareerBanner::create($data);
            }

            // Sync slide gallery images if uploaded
            if (isset($data['gallery_images']) && is_array($data['gallery_images'])) {
                foreach ($data['gallery_images'] as $index => $file) {
                    if ($file instanceof UploadedFile) {
                        $imagePath = $this->uploadOne($file, 'careers');
                        $banner->gallery()->create([
                            'image'      => $imagePath,
                            'sort_order' => $index + 1
                        ]);
                    }
                }
            }

            $this->purgeCareersCache();
            return $banner;
        });
    }

    /**
     * Delete slide thumbnail from career banner gallery.
     */
    public function deleteGallerySlide(CareerBannerGallery $slide): void
    {
        if ($slide->image) {
            $this->deleteOne('careers/' . $slide->image);
        }
        $slide->delete();
        $this->purgeCareersCache();
    }

    /**
     * Submit job application, process resume upload, and send email notification.
     */
    public function submitApplication(array $data): CareerApplication
    {
        if (isset($data['resume']) && $data['resume'] instanceof UploadedFile) {
            // Upload to resumes folder on public disk
            $data['resume'] = $this->uploadOne($data['resume'], 'resumes');
        }

        $data['status'] = 'New';

        return DB::transaction(function () use ($data) {
            $application = CareerApplication::create($data);

            // Send notification email to company admin
            $adminEmail = config('mail.from.address', 'careers@cri-insurance.com');
            try {
                Mail::to($adminEmail)->send(new CareerApplicationReceived($application));
            } catch (\Exception $e) {
                // Log mail sending errors, do not crash application transaction
                logger()->error('Failed to send job application email notification: ' . $e->getMessage());
            }

            return $application;
        });
    }

    /**
     * Update application candidate status.
     */
    public function updateApplicationStatus(CareerApplication $app, string $status): void
    {
        $app->update(['status' => $status]);
    }

    /* Delete Operations */

    public function deleteJobPost(Career $job): void
    {
        if ($job->featured_image) {
            $this->deleteOne('careers/' . $job->featured_image);
        }
        $job->delete();
        $this->purgeCareersCache();
    }

    public function deleteCategory(CareerCategory $category): void
    {
        $category->delete();
        $this->purgeCareersCache();
    }

    public function deleteResource(CareerResource $resource): void
    {
        $resource->delete();
        $this->purgeCareersCache();
    }

    public function deleteContactInfo(CareerContactInformation $contact): void
    {
        $contact->delete();
        $this->purgeCareersCache();
    }

    public function deleteCareerBanner(CareerBanner $banner): void
    {
        if ($banner->featured_image) {
            $this->deleteOne('careers/' . $banner->featured_image);
        }
        foreach ($banner->gallery as $slide) {
            if ($slide->image) {
                $this->deleteOne('careers/' . $slide->image);
            }
        }
        $banner->delete();
        $this->purgeCareersCache();
    }

    public function deleteApplication(CareerApplication $app): void
    {
        if ($app->resume) {
            $this->deleteOne('resumes/' . $app->resume);
        }
        $app->delete();
    }

    /**
     * Clear all cached keys related to careers listing.
     */
    public function purgeCareersCache(): void
    {
        Cache::flush();
    }
}
