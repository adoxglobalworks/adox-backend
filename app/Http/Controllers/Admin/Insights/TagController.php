<?php

namespace App\Http\Controllers\Admin\Insights;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveTagRequest;
use App\Models\InsightTag;
use App\Services\InsightService;

class TagController extends BaseController
{
    protected InsightService $insightService;

    public function __construct(InsightService $insightService)
    {
        $this->insightService = $insightService;
    }

    /**
     * Display a listing of tags.
     */
    public function index()
    {
        $tags = InsightTag::all();

        $this->seoInfo('Tags', 'Insights Management');

        return view('admin.insights.tags.index', compact('tags'));
    }

    /**
     * Store a newly created tag.
     */
    public function store(SaveTagRequest $request)
    {
        $this->insightService->saveTag($request->validated());

        return redirect()
            ->route('admin.insights.tags.index')
            ->with('success', 'Tag created successfully.');
    }

    /**
     * Update the specified tag.
     */
    public function update(SaveTagRequest $request, InsightTag $tag)
    {
        $this->insightService->saveTag($request->validated(), $tag);

        return redirect()
            ->route('admin.insights.tags.index')
            ->with('success', 'Tag updated successfully.');
    }

    /**
     * Remove the specified tag.
     */
    public function destroy(InsightTag $tag)
    {
        $tag->delete();

        return redirect()
            ->route('admin.insights.tags.index')
            ->with('success', 'Tag deleted successfully.');
    }
}
