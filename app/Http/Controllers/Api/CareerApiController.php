<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitApplicationRequest;
use App\Http\Resources\CareerListingResource;
use App\Http\Resources\CareerCategoryResource;
use App\Http\Resources\CareerResourceResource;
use App\Http\Resources\CareerContactResource;
use App\Http\Resources\CareerBannerResource;
use App\Services\CareerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CareerApiController extends Controller
{
    protected CareerService $careerService;

    public function __construct(CareerService $careerService)
    {
        $this->careerService = $careerService;
    }

    /**
     * Get Careers overview including listings, filters, resources, contact and promo banner.
     * 
     * GET /api/careers
     */
    public function index(Request $request): JsonResponse
    {
        $filters = [
            'search'   => $request->input('search'),
            'category' => $request->input('category'),
            'limit'    => $request->input('limit', 10),
            'page'     => $request->input('page', 1)
        ];

        $jobs = $this->careerService->getFilteredJobs($filters);
        $categories = $this->careerService->getActiveCategories();
        $resources = $this->careerService->getSidebarResources();
        $contact = $this->careerService->getActiveContactInfo();
        $banner = $this->careerService->getActivePromoBanner();

        return response()->json([
            'jobs'                => CareerListingResource::collection($jobs->items()),
            'categories'          => CareerCategoryResource::collection($categories),
            'resources'           => CareerResourceResource::collection($resources),
            'contact_information' => $contact ? new CareerContactResource($contact) : (object)[],
            'career_banner'       => $banner ? new CareerBannerResource($banner) : (object)[],
            'pagination'          => [
                'current_page' => $jobs->currentPage(),
                'last_page'    => $jobs->lastPage(),
                'total'        => $jobs->total()
            ]
        ]);
    }

    /**
     * Submit candidate job application.
     * 
     * POST /api/career-applications
     */
    public function apply(SubmitApplicationRequest $request): JsonResponse
    {
        $this->careerService->submitApplication($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Application submitted successfully.'
        ]);
    }
}
