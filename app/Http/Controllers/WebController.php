<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * WebController
 *
 * Clean API resource controller that serves JSON data to the Next.js frontend.
 * All methods return JSON responses only — no Blade rendering.
 *
 * Add your API endpoints here as the Next.js frontend grows.
 */
class WebController extends Controller
{
    /**
     * Health check / API root.
     *
     * GET /api/
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'status'  => 'ok',
            'message' => 'API is running.',
            'version' => '1.0.0',
        ]);
    }

    // -----------------------------------------------------------------------
    // Future API endpoints — add resource controllers below as needed
    // -----------------------------------------------------------------------

    /*
     * Example pattern for a resource:
     *
     * public function posts(Request $request): JsonResponse
     * {
     *     $posts = Post::where('status', 1)->paginate(10);
     *     return response()->json($posts);
     * }
     */
}
