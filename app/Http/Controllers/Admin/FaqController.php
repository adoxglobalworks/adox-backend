<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveFaqRequest;
use App\Models\Faq;
use App\Models\Page;
use App\Services\PageService;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    protected PageService $pageService;

    public function __construct(PageService $pageService)
    {
        $this->pageService = $pageService;
    }

    /**
     * Store a newly created FAQ in storage.
     */
    public function store(SaveFaqRequest $request, Page $page)
    {
        $faq = $this->pageService->saveFaq($page, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'FAQ added successfully.',
            'faq'     => $faq
        ]);
    }

    /**
     * Update the specified FAQ in storage.
     */
    public function update(SaveFaqRequest $request, Faq $faq)
    {
        $updatedFaq = $this->pageService->saveFaq($faq->page, $request->validated(), $faq);

        return response()->json([
            'success' => true,
            'message' => 'FAQ updated successfully.',
            'faq'     => $updatedFaq
        ]);
    }

    /**
     * Remove the specified FAQ from storage.
     */
    public function destroy(Faq $faq)
    {
        $this->pageService->deleteFaq($faq);

        return response()->json([
            'success' => true,
            'message' => 'FAQ deleted successfully.'
        ]);
    }

    /**
     * Reorder FAQs.
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:faqs,id'
        ]);

        $this->pageService->reorderFaqs($request->ids);

        return response()->json([
            'success' => true,
            'message' => 'FAQ sort order updated successfully.'
        ]);
    }
}
