<?php

namespace App\Http\Controllers\Admin\Insights;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveInsightCategoryRequest;
use App\Models\InsightCategory;
use App\Services\InsightService;

class CategoryController extends BaseController
{
    protected InsightService $insightService;

    public function __construct(InsightService $insightService)
    {
        $this->insightService = $insightService;
    }

    /**
     * Display a listing of the categories.
     */
    public function index()
    {
        
        $categories = InsightCategory::orderBy('sort_order')->get();
        
        $this->seoInfo('Categories', 'Insights Management');

        return view('admin.insights.categories.index', compact('categories'));
    }

    /**
     * Store a newly created category.
     */
    public function store(SaveInsightCategoryRequest $request)
    {
        $this->insightService->saveCategory($request->validated());

        return redirect()
            ->route('admin.insights.categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Update the specified category.
     */
    public function update(SaveInsightCategoryRequest $request, InsightCategory $category)
    {
        $this->insightService->saveCategory($request->validated(), $category);

        return redirect()
            ->route('admin.insights.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified category.
     */
    public function destroy(InsightCategory $category)
    {
        $category->delete();

        return redirect()
            ->route('admin.insights.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
