<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InsightTag;
use Illuminate\Http\JsonResponse;

class TagApiController extends Controller
{
    /**
     * Get a list of active insight tags.
     *
     * GET /api/insights/tags
     */
    public function index(): JsonResponse
    {
        $tags = InsightTag::active()->orderBy('name')->get();

        return response()->json([
            'status' => 'success',
            'data'   => $tags
        ]);
    }
}
