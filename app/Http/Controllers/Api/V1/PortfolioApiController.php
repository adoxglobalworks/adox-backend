<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortfolioApiController extends Controller
{
    /**
     * List active portfolio categories with their active portfolio items.
     *
     * GET /api/v1/portfolio-categories
     */
    public function categories(): JsonResponse
    {
        $categories = PortfolioCategory::active()
            ->with('activePortfolios')
            ->withCount(['portfolios as portfolios_count' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $categories,
        ]);
    }

    /**
     * Retrieve a single active portfolio category and its items by slug.
     *
     * GET /api/v1/portfolio-categories/{slug}
     */
    public function showCategory(string $slug): JsonResponse
    {
        $category = PortfolioCategory::active()
            ->with('activePortfolios')
            ->where('slug', $slug)
            ->first();

        if (!$category) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Portfolio category not found.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $category,
        ]);
    }

    /**
     * List active Adox portfolios with optional category, industry, featured, and search filters.
     *
     * GET /api/v1/portfolios
     */
    public function index(Request $request): JsonResponse
    {
        $query = Portfolio::active()->with('portfolioCategory');

        if ($request->filled('category')) {
            $categorySlug = $request->string('category')->toString();
            $query->where(function ($q) use ($categorySlug) {
                $q->where('category', $categorySlug)
                    ->orWhereHas('portfolioCategory', function ($cq) use ($categorySlug) {
                        $cq->where('slug', $categorySlug);
                    });
            });
        }

        if ($request->filled('industry')) {
            $query->where('industry', $request->string('industry')->toString());
        }

        if ($request->boolean('featured')) {
            $query->featured();
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('client_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('industry', 'like', "%{$search}%");
            });
        }

        $portfolios = $query->orderBy('sort_order')->orderByDesc('created_at')->get();

        return response()->json([
            'status' => 'success',
            'data'   => $portfolios,
        ]);
    }

    /**
     * Retrieve a single active portfolio item by slug.
     *
     * GET /api/v1/portfolios/{slug}
     */
    public function show(string $slug): JsonResponse
    {
        $portfolio = Portfolio::active()
            ->with('portfolioCategory')
            ->where('slug', $slug)
            ->first();

        if (!$portfolio) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Portfolio item not found.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $portfolio,
        ]);
    }
}
