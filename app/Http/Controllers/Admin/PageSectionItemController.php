<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveSectionItemRequest;
use App\Models\PageSection;
use App\Models\PageSectionItem;
use App\Services\PageService;
use Illuminate\Http\Request;

class PageSectionItemController extends Controller
{
    protected PageService $pageService;

    public function __construct(PageService $pageService)
    {
        $this->pageService = $pageService;
    }

    /**
     * Store a newly created item in storage.
     */
    public function store(SaveSectionItemRequest $request, PageSection $section)
    {
        $item = $this->pageService->saveSectionItem($section, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Item added successfully.',
            'item'    => $item
        ]);
    }

    /**
     * Update the specified item in storage.
     */
    public function update(SaveSectionItemRequest $request, PageSectionItem $item)
    {
        $updatedItem = $this->pageService->saveSectionItem($item->section, $request->validated(), $item);

        return response()->json([
            'success' => true,
            'message' => 'Item updated successfully.',
            'item'    => $updatedItem
        ]);
    }

    /**
     * Remove the specified item from storage.
     */
    public function destroy(PageSectionItem $item)
    {
        $this->pageService->deleteSectionItem($item);

        return response()->json([
            'success' => true,
            'message' => 'Item deleted successfully.'
        ]);
    }

    /**
     * Reorder repeatable items.
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:page_section_items,id'
        ]);

        $this->pageService->reorderSectionItems($request->ids);

        return response()->json([
            'success' => true,
            'message' => 'Sort order updated successfully.'
        ]);
    }
}
