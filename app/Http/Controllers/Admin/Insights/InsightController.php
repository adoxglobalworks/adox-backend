<?php

namespace App\Http\Controllers\Admin\Insights;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveInsightRequest;
use App\Models\Insight;
use App\Models\InsightCategory;
use App\Models\InsightIndustry;
use App\Models\InsightRole;
use App\Models\InsightTag;
use App\Services\InsightService;
use Illuminate\Http\Request;

class InsightController extends BaseController
{
    protected InsightService $insightService;

    public function __construct(InsightService $insightService)
    {
        $this->insightService = $insightService;
    }

    /**
     * Display a listing of the insights.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $insights = Insight::select([
                'id',
                'title',
                'slug',
                'featured_image',
                'content_type',
                'published_at',
                'is_featured',
                'status'
            ])->get();

            return response()->json(['data' => $insights]);
        }

        $this->seoInfo('Articles', 'Insights Management');

        return view('admin.insights.index');
    }

    /**
     * Show the form for creating a new insight.
     */
    public function create()
    {
        $categories = InsightCategory::active()->get();
        $roles = InsightRole::active()->get();
        $industries = InsightIndustry::active()->get();
        $tags = InsightTag::active()->get();

        $this->seoInfo('Add New Insight', 'Insights Management');

        return view('admin.insights.form', compact('categories', 'roles', 'industries', 'tags'));
    }

    /**
     * Store a newly created insight in storage.
     */
    public function store(SaveInsightRequest $request)
    {
        $this->insightService->saveInsight($request->validated());

        return redirect()
            ->route('admin.insights.articles.index')
            ->with('success', 'Insight created successfully.');
    }

    /**
     * Show the form for editing the specified insight.
     */
    public function edit(Insight $insight)
    {
        $insight->load(['categories', 'roles', 'industries', 'tags']);

        $categories = InsightCategory::active()->get();
        $roles = InsightRole::active()->get();
        $industries = InsightIndustry::active()->get();
        $tags = InsightTag::active()->get();

        $this->seoInfo('Edit Insight', 'Insights Management');

        return view('admin.insights.form', compact('insight', 'categories', 'roles', 'industries', 'tags'));
    }

    /**
     * Update the specified insight in storage.
     */
    public function update(SaveInsightRequest $request, Insight $insight)
    {
        $this->insightService->saveInsight($request->validated(), $insight);

        return redirect()
            ->route('admin.insights.articles.index')
            ->with('success', 'Insight updated successfully.');
    }

    /**
     * Remove the specified insight from storage.
     */
    public function destroy(Insight $insight)
    {
        $this->insightService->deleteInsight($insight);

        return redirect()
            ->route('admin.insights.articles.index')
            ->with('success', 'Insight deleted successfully.');
    }
}
