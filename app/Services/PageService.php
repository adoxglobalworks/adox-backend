<?php

namespace App\Services;

use App\Models\Faq;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionItem;
use App\Traits\UploadAble;
use Illuminate\Support\Facades\Cache;

class PageService
{
    use UploadAble;

    /**
     * Get page details with cached active sections and FAQs.
     *
     * @param string $key
     * @return Page|null
     */
    public function getPageDetails(string $key): ?Page
    {
        return Cache::remember("page_{$key}", now()->addHours(24), function () use ($key) {
            return Page::where('page_key', $key)
                ->with([
                    'sections' => function ($q) {
                        $q->active()->with([
                            'contents',
                            'items' => function ($qi) {
                                $qi->active()->ordered();
                            }
                        ]);
                    },
                    'faqs' => function ($q) {
                        $q->active()->ordered();
                    }
                ])
                ->first();
        });
    }

    /**
     * Update section fields in page_section_contents.
     * Handles file uploads automatically if present in the data array.
     *
     * @param PageSection $section
     * @param array $data
     * @return void
     */
    public function updateSectionContents(PageSection $section, array $data): void
    {
        foreach ($data as $field => $value) {
            // Ignore token or method fields if sent by accident
            if (in_array($field, ['_token', '_method'])) {
                continue;
            }

            if ($value instanceof \Illuminate\Http\UploadedFile) {
                // Delete old image if it exists
                $oldContent = $section->contents()->where('field_name', $field)->first();
                if ($oldContent && $oldContent->field_value) {
                    $this->deleteOne($oldContent->field_value);
                }

                $path = $this->uploadOne($value, 'pages');
                $section->contents()->updateOrCreate(
                    ['field_name' => $field],
                    ['field_value' => $path]
                );
            } else {
                $section->contents()->updateOrCreate(
                    ['field_name' => $field],
                    ['field_value' => is_null($value) ? '' : $value]
                );
            }
        }

        $this->clearPageCache($section->page->page_key);
    }

    /**
     * Save (create or update) a repeatable page section item.
     *
     * @param PageSection $section
     * @param array $data
     * @param PageSectionItem|null $item
     * @return PageSectionItem
     */
    public function saveSectionItem(PageSection $section, array $data, ?PageSectionItem $item = null): PageSectionItem
    {
        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            if ($item && $item->image) {
                $this->deleteOne($item->image);
            }
            $data['image'] = $this->uploadOne($data['image'], 'pages');
        }

        if ($item) {
            $item->update($data);
        } else {
            if (!isset($data['sort_order'])) {
                $data['sort_order'] = $section->items()->max('sort_order') + 1;
            }
            $item = $section->items()->create(array_merge($data, [
                'page_section_id' => $section->id
            ]));
        }

        $this->clearPageCache($section->page->page_key);

        return $item;
    }

    /**
     * Delete a repeatable page section item.
     *
     * @param PageSectionItem $item
     * @return void
     */
    public function deleteSectionItem(PageSectionItem $item): void
    {
        if ($item->image) {
            $this->deleteOne($item->image);
        }

        $pageKey = $item->section->page->page_key;
        $item->delete();

        $this->clearPageCache($pageKey);
    }

    /**
     * Reorder repeatable items.
     *
     * @param array $orderedIds
     * @return void
     */
    public function reorderSectionItems(array $orderedIds): void
    {
        foreach ($orderedIds as $index => $id) {
            PageSectionItem::where('id', $id)->update(['sort_order' => $index]);
        }

        if (!empty($orderedIds)) {
            $firstItem = PageSectionItem::with('section.page')->find($orderedIds[0]);
            if ($firstItem && $firstItem->section && $firstItem->section->page) {
                $this->clearPageCache($firstItem->section->page->page_key);
            }
        }
    }

    /**
     * Save (create or update) a page FAQ.
     *
     * @param Page $page
     * @param array $data
     * @param Faq|null $faq
     * @return Faq
     */
    public function saveFaq(Page $page, array $data, ?Faq $faq = null): Faq
    {
        if ($faq) {
            $faq->update($data);
        } else {
            if (!isset($data['sort_order'])) {
                $data['sort_order'] = $page->faqs()->max('sort_order') + 1;
            }
            $faq = $page->faqs()->create(array_merge($data, [
                'page_id' => $page->id
            ]));
        }

        $this->clearPageCache($page->page_key);

        return $faq;
    }

    /**
     * Delete a page FAQ.
     *
     * @param Faq $faq
     * @return void
     */
    public function deleteFaq(Faq $faq): void
    {
        $pageKey = $faq->page->page_key;
        $faq->delete();

        $this->clearPageCache($pageKey);
    }

    /**
     * Reorder FAQs.
     *
     * @param array $orderedIds
     * @return void
     */
    public function reorderFaqs(array $orderedIds): void
    {
        foreach ($orderedIds as $index => $id) {
            Faq::where('id', $id)->update(['sort_order' => $index]);
        }

        if (!empty($orderedIds)) {
            $firstFaq = Faq::with('page')->find($orderedIds[0]);
            if ($firstFaq && $firstFaq->page) {
                $this->clearPageCache($firstFaq->page->page_key);
            }
        }
    }

    /**
     * Update page SEO fields.
     *
     * @param Page $page
     * @param array $data
     * @return void
     */
    public function updatePageSeo(Page $page, array $data): void
    {
        if (isset($data['og_image']) && $data['og_image'] instanceof \Illuminate\Http\UploadedFile) {
            if ($page->og_image) {
                $this->deleteOne($page->og_image);
            }
            $data['og_image'] = $this->uploadOne($data['og_image'], 'pages');
        }

        $page->update($data);

        $this->clearPageCache($page->page_key);
    }

    /**
     * Clear page cached structures.
     *
     * @param string $key
     * @return void
     */
    public function clearPageCache(string $key): void
    {
        Cache::forget("page_{$key}");
    }
}
