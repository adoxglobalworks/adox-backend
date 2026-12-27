<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceApiController extends Controller
{
    /**
     * List active service categories with their active services.
     *
     * GET /api/v1/service-categories
     */
    public function categories(): JsonResponse
    {
        $categories = ServiceCategory::active()
            ->with('activeServices')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $categories,
        ]);
    }

    /**
     * Retrieve a single active service category and its active services by slug.
     *
     * GET /api/v1/service-categories/{slug}
     */
    public function showCategory(string $slug): JsonResponse
    {
        $category = ServiceCategory::active()
            ->with('activeServices')
            ->where('slug', $slug)
            ->first();

        if (!$category) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Service category not found.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $category,
        ]);
    }

    /**
     * List active Adox services with optional category, featured, and search filters.
     *
     * GET /api/v1/services
     */
    public function index(Request $request): JsonResponse
    {
        $query = Service::active()->with('serviceCategory');

        if ($request->filled('category')) {
            $categorySlug = $request->string('category')->toString();
            $query->where(function ($q) use ($categorySlug) {
                $q->where('category', $categorySlug)
                    ->orWhereHas('serviceCategory', function ($cq) use ($categorySlug) {
                        $cq->where('slug', $categorySlug);
                    });
            });
        }

        if ($request->boolean('featured')) {
            $query->featured();
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $services = $query->orderBy('sort_order')->orderBy('title')->get();

        return response()->json([
            'status' => 'success',
            'data'   => $services,
        ]);
    }

    /**
     * Retrieve a single active service by slug with category and related services.
     *
     * GET /api/v1/services/{slug}
     */
    public function show(string $slug): JsonResponse
    {
        $service = Service::active()
            ->with('serviceCategory')
            ->where('slug', $slug)
            ->first();

        if (!$service) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Service not found.',
            ], 404);
        }

        $related = $service->service_category_id
            ? Service::active()
                ->where('service_category_id', $service->service_category_id)
                ->where('id', '!=', $service->id)
                ->orderBy('sort_order')
                ->get(['id', 'title', 'slug', 'short_description', 'icon', 'image'])
            : collect();

        return response()->json([
            'status' => 'success',
            'data'   => array_merge($service->toArray(), [
                'related_services' => $related,
            ]),
        ]);
    }
}
