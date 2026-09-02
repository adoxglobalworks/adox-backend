<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveHeroSlideRequest;
use App\Models\HeroSlide;
use App\Services\HeroSlideService;
use Illuminate\Http\Request;

class HeroSlideController extends BaseController
{
    protected HeroSlideService $heroSlideService;

    public function __construct(HeroSlideService $heroSlideService)
    {
        $this->heroSlideService = $heroSlideService;
    }

    /**
     * Display a listing of hero slides.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $slides = HeroSlide::orderBy('sort_order', 'asc')->get();
            return response()->json(['data' => $slides]);
        }

        $this->seoInfo('Hero Slides Management', 'Homepage');

        return view('admin.hero-slides.index');
    }

    /**
     * Show the form for creating a new hero slide.
     */
    public function create()
    {
        $this->seoInfo('Add New Hero Slide', 'Homepage');

        return view('admin.hero-slides.form');
    }

    /**
     * Store a newly created hero slide in storage.
     */
    public function store(SaveHeroSlideRequest $request)
    {
        $this->heroSlideService->saveHeroSlide($request->validated());

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Hero slide created successfully.');
    }

    /**
     * Show the form for editing the specified hero slide.
     */
    public function edit(HeroSlide $heroSlide)
    {
        $this->seoInfo('Edit Hero Slide', 'Homepage');

        return view('admin.hero-slides.form', compact('heroSlide'));
    }

    /**
     * Update the specified hero slide in storage.
     */
    public function update(SaveHeroSlideRequest $request, HeroSlide $heroSlide)
    {
        $this->heroSlideService->saveHeroSlide($request->validated(), $heroSlide);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Hero slide updated successfully.');
    }

    /**
     * Remove the specified hero slide from storage.
     */
    public function destroy(HeroSlide $heroSlide)
    {
        $this->heroSlideService->deleteHeroSlide($heroSlide);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Hero slide deleted successfully.');
    }

    /**
     * Toggle active status of hero slide.
     */
    public function toggleStatus(HeroSlide $heroSlide)
    {
        $newStatus = $this->heroSlideService->toggleStatus($heroSlide);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.',
            'status' => $newStatus
        ]);
    }

    /**
     * Update sort order.
     */
    public function updateSort(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:hero_slides,id'
        ]);

        $this->heroSlideService->updateSortOrder($request->ids);

        return response()->json([
            'success' => true,
            'message' => 'Sort order updated successfully.'
        ]);
    }
}
