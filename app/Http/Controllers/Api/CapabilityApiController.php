<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CapabilityListingResource;
use App\Http\Resources\CapabilityDetailResource;
use App\Services\CapabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CapabilityApiController extends Controller
{
    protected CapabilityService $capabilityService;

    public function __construct(CapabilityService $capabilityService)
    {
        $this->capabilityService = $capabilityService;
    }

    /**
     * Get list of capabilities.
     * 
     * GET /api/capabilities
     */
    public function index(Request $request): JsonResponse
    {
        $filters = [
            'search' => $request->input('search'),
            'limit'  => $request->input('limit', 100),
            'page'   => $request->input('page', 1),
            'type'   => $request->input('type', null),
        ];

        $capabilities = $this->capabilityService->getActiveCapabilities($filters);

        return response()->json([
            'data' => CapabilityListingResource::collection($capabilities->items()),
            'pagination' => [
                'current_page' => $capabilities->currentPage(),
                'last_page'    => $capabilities->lastPage(),
                'total'        => $capabilities->total(),
            ]
        ]);
    }

    /**
     * Get detail of a specific capability by slug.
     * 
     * GET /api/capabilities/{slug}
     */
    public function show(string $slug): JsonResponse
    {
        $capability = $this->capabilityService->getCapabilityBySlug($slug);

        if (!$capability) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Capability not found.'
            ], 404);
        }

        return response()->json(new CapabilityDetailResource($capability));
    }
}
