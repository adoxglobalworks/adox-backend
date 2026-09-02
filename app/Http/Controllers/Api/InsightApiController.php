<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Insight;
use App\Models\InsightCategory;
use App\Models\InsightIndustry;
use App\Models\InsightRole;
use App\Models\InsightTag;
use App\Services\InsightService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InsightApiController extends Controller
{
    protected InsightService $insightService;

    public function __construct(InsightService $insightService)
    {
        $this->insightService = $insightService;
    }

    /**
     * Get a paginated, filtered list of published insights.
     * Includes metadata filters (categories, tags, etc.) for UI dropdowns.
     *
     * GET /api/insights
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'search',
            'category',
            'role',
            'industry',
            'type',
            'featured',
            'limit',
            'page'
        ]);
        //  $filters['type'] != 'News';

        $insights = $this->insightService->getFilteredInsights($filters);

        // Fetch meta selections
        $categories = InsightCategory::active()->orderBy('sort_order')->get();
        $roles = InsightRole::active()->get();
        $industries = InsightIndustry::active()->get();
        $tags = InsightTag::active()->get();

        // Extra dynamic sections
        $latest = Insight::published()
            ->with(['categories', 'author'])
            ->latest('published_at')
            ->limit(6)
            ->get();

        $featured = Insight::published()
            ->featured()
            ->with(['categories', 'author'])
            ->latest('published_at')
            ->limit(6)
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'insights'   => $insights,
                'featured'   => $featured,
                'latest'     => $latest,
                'categories' => $categories,
                'roles'      => $roles,
                'industries' => $industries,
                'tags'       => $tags
            ]
        ]);
    }

    /**
     * Get detail parameters for a single insight article.
     *
     * GET /api/insights/{slug}
     */
    public function show(string $slug): JsonResponse
    {
        $insight = Insight::published()
            ->where('slug', $slug)
            ->with(['categories', 'roles', 'industries', 'tags', 'author'])
            ->first();

        if (!$insight) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Insight post not found.'
            ], 404);
        }

        $related = $this->insightService->getRelatedInsights($insight);

        return response()->json([
            'status' => 'success',
            'data'   => [
                'insight' => $insight,
                'related' => $related
            ]
        ]);
    }

    /**
     * Retrieve featured categories (Featured Topics).
     *
     * GET /api/insights/featured-topics
     */
    public function featuredTopics(): JsonResponse
    {
        $topics = $this->insightService->getFeaturedTopics();

        return response()->json([
            'status' => 'success',
            'data'   => $topics
        ]);
    }
}
