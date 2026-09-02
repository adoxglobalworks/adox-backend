<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Insight;
use App\Models\InsightCategory;
use App\Services\InsightService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsApiController extends Controller
{
    protected InsightService $insightService;

    public function __construct(InsightService $insightService)
    {
        $this->insightService = $insightService;
    }

    /**
     * Get a paginated, filtered list of published news items.
     * Includes featured/latest lists and categories for frontend view binding.
     *
     * GET /api/news
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'search',
            'category',
            'limit',
            'page'
        ]);
        
        // Enforce content type to be News
        $filters['type'] = 'News';

        $news = $this->insightService->getFilteredInsights($filters);

        // Fetch categories for sidebar/navigation
        $categories = InsightCategory::active()->orderBy('sort_order')->get();

        // Extra layout widgets
        $latest = Insight::published()
            ->where('content_type', 'News')
            ->with(['categories', 'author'])
            ->latest('published_at')
            ->limit(3)
            ->get();

        $featured = Insight::published()
            ->where('content_type', 'News')
            ->featured()
            ->with(['categories', 'author'])
            ->latest('published_at')
            ->limit(3)
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'news'       => $news,
                'featured'   => $featured,
                'latest'     => $latest,
                'categories' => $categories
            ]
        ]);
    }

    /**
     * Get details of a single published news item by slug.
     *
     * GET /api/news/{slug}
     */
    public function show(string $slug): JsonResponse
    {
        $newsItem = Insight::published()
            ->where('content_type', 'News')
            ->where('slug', $slug)
            ->with(['categories', 'roles', 'industries', 'tags', 'author'])
            ->first();

        if (!$newsItem) {
            return response()->json([
                'status'  => 'error',
                'message' => 'News article not found.'
            ], 404);
        }

        // Fetch related items restricted to News content type
        $related = $this->insightService->getRelatedInsights($newsItem, 3, 'News');

        return response()->json([
            'status' => 'success',
            'data'   => [
                'news'    => $newsItem,
                'related' => $related
            ]
        ]);
    }

    /**
     * Get a list of active news categories.
     *
     * GET /api/news/categories
     */
    public function categories(): JsonResponse
    {
        $categories = InsightCategory::active()->orderBy('sort_order')->get();

        return response()->json([
            'status' => 'success',
            'data'   => $categories
        ]);
    }
}
