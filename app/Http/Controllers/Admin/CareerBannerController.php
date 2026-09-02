<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveCareerBannerRequest;
use App\Models\CareerBanner;
use App\Models\CareerBannerGallery;
use App\Services\CareerService;
use Illuminate\Http\Request;

class CareerBannerController extends BaseController
{
    protected CareerService $careerService;

    public function __construct(CareerService $careerService)
    {
        $this->careerService = $careerService;
    }

    /**
     * Display a listing of banners.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $banners = CareerBanner::select([
                'id',
                'title',
                'subtitle',
                'sort_order',
                'status',
                'updated_at'
            ])->get();

            return response()->json(['data' => $banners]);
        }

        $this->seoInfo('Career Banners Management', 'Careers');

        return view('admin.careers.banners.index');
    }

    /**
     * Show the form for creating a new banner.
     */
    public function create()
    {
        $this->seoInfo('Add New Career Banner', 'Careers');

        return view('admin.careers.banners.form');
    }

    /**
     * Store a newly created banner.
     */
    public function store(SaveCareerBannerRequest $request)
    {
        $this->careerService->saveCareerBanner($request->validated());

        return redirect()
            ->route('admin.careers.banners.index')
            ->with('success', 'Career banner created successfully.');
    }

    /**
     * Show the form for editing the specified banner.
     */
    public function edit(CareerBanner $banner)
    {
        $banner->load('gallery');

        $this->seoInfo('Edit Career Banner', 'Careers');

        return view('admin.careers.banners.form', compact('banner'));
    }

    /**
     * Update the specified banner.
     */
    public function update(SaveCareerBannerRequest $request, CareerBanner $banner)
    {
        $this->careerService->saveCareerBanner($request->validated(), $banner);

        return redirect()
            ->route('admin.careers.banners.index')
            ->with('success', 'Career banner updated successfully.');
    }

    /**
     * Remove the specified banner.
     */
    public function destroy(CareerBanner $banner)
    {
        $this->careerService->deleteCareerBanner($banner);

        return redirect()
            ->route('admin.careers.banners.index')
            ->with('success', 'Career banner deleted successfully.');
    }

    /**
     * Delete a specific gallery slide from a banner.
     * 
     * DELETE /admin/careers/gallery/{slide}
     */
    public function destroySlide(CareerBannerGallery $slide)
    {
        $bannerId = $slide->career_banner_id;
        $this->careerService->deleteGallerySlide($slide);

        return redirect()
            ->route('admin.careers.banners.edit', $bannerId)
            ->with('success', 'Gallery image deleted successfully.');
    }
}
