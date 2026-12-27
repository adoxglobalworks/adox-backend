<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InsightCategory;
use Illuminate\Http\JsonResponse;

class CategoryApiController extends Controller
{
    /**
     * Get a list of active insight categories.
     *
     * GET /api/insights/categories
     */
    public function index(): JsonResponse
    {
        $categories = InsightCategory::active()
            ->withCount(['insights as posts_count' => fn ($q) => $q->published()])
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $categories
        ]);
    }
}
