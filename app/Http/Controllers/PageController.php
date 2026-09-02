<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Services\PageService;
use Illuminate\Http\JsonResponse;

class PageController extends Controller
{
    protected PageService $pageService;

    public function __construct(PageService $pageService)
    {
        $this->pageService = $pageService;
    }

    /**
     * Return page content as RESTful JSON for the Next.js frontend.
     *
     * @param string $slug
     * @return JsonResponse
     */
    public function apiShow(string $slug): JsonResponse
    {
        $page = Page::active()
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)->orWhere('page_key', $slug);
            })
            ->first();

        if (!$page) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Page not found'
            ], 404);
        }

        $pageDetails = $this->pageService->getPageDetails($page->page_key);

        return response()->json([
            'status' => 'success',
            'data'   => $pageDetails
        ]);
    }

    /**
     * Return homepage CMS page structure for Next.js.
     *
     * @return JsonResponse
     */
    public function homepageCms(): JsonResponse
    {
        $page = Page::active()
            ->where(function ($q) {
                $q->where('slug', 'home-page')->orWhere('page_key', 'home-page');
            })
            ->first();

        if (!$page) {
            return response()->json([
                'success' => false,
                'message' => 'Homepage CMS page not found'
            ], 404);
        }

        $pageDetails = $this->pageService->getPageDetails($page->page_key);

        return response()->json([
            'success'  => true,
            'slug'     => 'home-page',
            'sections' => $pageDetails->sections
        ]);
    }
}
