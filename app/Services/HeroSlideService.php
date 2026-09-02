<?php

namespace App\Services;

use App\Models\HeroSlide;
use App\Traits\UploadAble;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;

class HeroSlideService
{
    use UploadAble;

    /**
     * Create or update a Hero Slide.
     */
    public function saveHeroSlide(array $data, ?HeroSlide $slide = null): HeroSlide
    {
        // Handle background image upload
        if (isset($data['background_image']) && $data['background_image'] instanceof UploadedFile) {
            if ($slide && $slide->background_image) {
                $this->deleteOne('hero/' . $slide->background_image);
            }
            $data['background_image'] = $this->uploadOne($data['background_image'], 'hero');
        }

        // Handle thumbnail image removal or upload
        if (!empty($data['remove_thumbnail_image'])) {
            if ($slide && $slide->thumbnail_image) {
                $this->deleteOne('hero/' . $slide->thumbnail_image);
            }
            $data['thumbnail_image'] = null;
        } elseif (isset($data['thumbnail_image']) && $data['thumbnail_image'] instanceof UploadedFile) {
            if ($slide && $slide->thumbnail_image) {
                $this->deleteOne('hero/' . $slide->thumbnail_image);
            }
            $data['thumbnail_image'] = $this->uploadOne($data['thumbnail_image'], 'hero');
        }
        unset($data['remove_thumbnail_image']);

        // Convert active checkbox status
        $data['is_active'] = (bool)($data['is_active'] ?? false);

        if ($slide) {
            $slide->update($data);
        } else {
            $slide = HeroSlide::create($data);
        }

        $this->purgeCache();

        return $slide;
    }

    /**
     * Delete a Hero Slide.
     */
    public function deleteHeroSlide(HeroSlide $slide): void
    {
        if ($slide->background_image) {
            $this->deleteOne('hero/' . $slide->background_image);
        }

        if ($slide->thumbnail_image) {
            $this->deleteOne('hero/' . $slide->thumbnail_image);
        }

        $slide->delete();
        $this->purgeCache();
    }

    /**
     * Toggle the active status of a slide.
     */
    public function toggleStatus(HeroSlide $slide): bool
    {
        $slide->is_active = !$slide->is_active;
        $slide->save();

        $this->purgeCache();

        return $slide->is_active;
    }

    /**
     * Update the sort order of slides.
     */
    public function updateSortOrder(array $ids): void
    {
        foreach ($ids as $index => $id) {
            HeroSlide::where('id', $id)->update(['sort_order' => $index + 1]);
        }

        $this->purgeCache();
    }

    /**
     * Purge the home page hero slides cache.
     */
    public function purgeCache(): void
    {
        Cache::forget('homepage_hero_slides');
    }
}
