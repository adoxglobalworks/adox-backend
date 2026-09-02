<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\UpdatePageSeoRequest;
use App\Http\Requests\UpdateSectionContentsRequest;
use App\Models\Page;
use App\Models\PageSection;
use App\Services\PageService;
use Illuminate\Http\Request;

class PageController extends BaseController
{
    protected PageService $pageService;

    public function __construct(PageService $pageService)
    {
        $this->pageService = $pageService;
    }

    /**
     * Display a listing of website pages.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $pages = Page::select(['id', 'title', 'slug', 'status', 'updated_at'])->get();
            return response()->json(['data' => $pages]);
        }

        $this->seoInfo('Pages Management', 'CMS');

        return view('admin.pages.index');
    }

    /**
     * Show the edit form with sections tabs.
     */
    public function edit(Page $page)
    {
        $page->load([
            'sections' => function ($q) {
                $q->orderBy('sort_order')->with(['contents', 'items' => function ($qi) {
                    $qi->orderBy('sort_order');
                }]);
            },
            'faqs' => function ($q) {
                $q->orderBy('sort_order');
            }
        ]);

        $this->seoInfo("Edit {$page->title}", 'Pages Management');

        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update section contents.
     */
    public function updateSection(UpdateSectionContentsRequest $request, Page $page, PageSection $section)
    {
        $this->pageService->updateSectionContents($section, $request->validated());

        return redirect()
            ->route('admin.pages.edit', $page->id)
            ->with('success', "{$section->section_name} updated successfully.");
    }

    /**
     * Update SEO settings.
     */
    public function updateSeo(UpdatePageSeoRequest $request, Page $page)
    {
        $this->pageService->updatePageSeo($page, $request->validated());

        return redirect()
            ->route('admin.pages.edit', $page->id)
            ->with('success', 'SEO settings updated successfully.');
    }
}
