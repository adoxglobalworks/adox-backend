<?php

namespace App\Http\Controllers\Admin\Insights;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveIndustryRequest;
use App\Models\InsightIndustry;
use App\Models\Insight;
use App\Services\InsightService;
use Illuminate\Http\Request;

class IndustryController extends BaseController
{
    protected InsightService $insightService;

    public function __construct(InsightService $insightService)
    {
        $this->insightService = $insightService;
    }

    /**
     * Display a listing of industries.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $industries = InsightIndustry::select([
                'id',
                'featured_image',
                'name',
                'slug',
                'status',
                'sort_order',
                'updated_at'
            ])->get();

            return response()->json(['data' => $industries]);
        }

        $this->seoInfo('Industries', 'Insights Management');

        return view('admin.insights.industries.index');
    }

    /**
     * Show the form for creating a new industry.
     */
    public function create()
    {
        $insights = Insight::published()->orderBy('title')->get();

        $this->seoInfo('Add New Industry', 'Insights Management');

        return view('admin.insights.industries.form', compact('insights'));
    }

    /**
     * Store a newly created industry.
     */
    public function store(SaveIndustryRequest $request)
    {
        $this->insightService->saveIndustry($request->validated());

        return redirect()
            ->route('admin.insights.industries.index')
            ->with('success', 'Industry created successfully.');
    }

    /**
     * Show the form for editing the specified industry.
     */
    public function edit(InsightIndustry $industry)
    {
        $industry->load('insights');
        $insights = Insight::published()->orderBy('title')->get();

        $this->seoInfo('Edit Industry', 'Insights Management');

        return view('admin.insights.industries.form', compact('industry', 'insights'));
    }

    /**
     * Update the specified industry.
     */
    public function update(SaveIndustryRequest $request, InsightIndustry $industry)
    {
        $this->insightService->saveIndustry($request->validated(), $industry);

        return redirect()
            ->route('admin.insights.industries.index')
            ->with('success', 'Industry updated successfully.');
    }

    /**
     * Remove the specified industry.
     */
    public function destroy(InsightIndustry $industry)
    {
        $this->insightService->deleteIndustry($industry);

        return redirect()
            ->route('admin.insights.industries.index')
            ->with('success', 'Industry deleted successfully.');
    }
}
