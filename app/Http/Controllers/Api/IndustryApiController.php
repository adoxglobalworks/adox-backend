<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InsightIndustry;
use App\Http\Resources\IndustryListingResource;
use App\Http\Resources\IndustryDetailResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class IndustryApiController extends Controller
{
    /**
     * Get a list of active industries.
     *
     * GET /api/industries
     */
    public function index()
    {
        $industries = Cache::remember('industries_list', now()->addHours(24), function () {
            return InsightIndustry::active()->orderBy('sort_order')->get();
        });

        return IndustryListingResource::collection($industries);
    }

    /**
     * Get active industries for metadata filtering.
     *
     * GET /api/insights/industries
     */
    public function filtersIndex(): JsonResponse
    {
        $industries = Cache::remember('industries_filter_list', now()->addHours(24), function () {
            return InsightIndustry::active()->orderBy('name')->get();
        });

        return response()->json([
            'status' => 'success',
            'data'   => $industries
        ]);
    }

    /**
     * Get detail of a specific industry by slug.
     *
     * GET /api/industries/{slug}
     */
    public function show(string $slug): JsonResponse
    {
        $cacheKey = 'industry_detail_' . $slug;

        $industry = Cache::remember($cacheKey, now()->addHours(24), function () use ($slug) {
            return InsightIndustry::active()
                ->where('slug', $slug)
                ->with(['insights' => function ($q) {
                    $q->published();
                }])
                ->first();
        });

        if (!$industry) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Industry not found.'
            ], 404);
        }

        // Direct json response to avoid default Laravel 'data' wrap on detail
        return response()->json(new IndustryDetailResource($industry));
    }
}
