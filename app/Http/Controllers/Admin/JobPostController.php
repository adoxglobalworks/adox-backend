<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveJobPostRequest;
use App\Models\Career;
use App\Models\CareerCategory;
use App\Services\CareerService;
use Illuminate\Http\Request;

class JobPostController extends BaseController
{
    protected CareerService $careerService;

    public function __construct(CareerService $careerService)
    {
        $this->careerService = $careerService;
    }

    /**
     * Display a listing of job posts.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $jobs = Career::with('category')->select([
                'id',
                'title',
                'slug',
                'location',
                'working_style',
                'category_id',
                'language',
                'status',
                'published_at',
                'updated_at'
            ])->get();

            return response()->json(['data' => $jobs]);
        }

        $this->seoInfo('Job Posts Management', 'Careers');

        return view('admin.careers.jobs.index');
    }

    /**
     * Show the form for creating a new job post.
     */
    public function create()
    {
        $categories = CareerCategory::orderBy('name')->get();

        $this->seoInfo('Add New Job Post', 'Careers');

        return view('admin.careers.jobs.form', compact('categories'));
    }

    /**
     * Store a newly created job post in storage.
     */
    public function store(SaveJobPostRequest $request)
    {
        $this->careerService->saveJobPost($request->validated());

        return redirect()
            ->route('admin.careers.jobs.index')
            ->with('success', 'Job post created successfully.');
    }

    /**
     * Show the form for editing the specified job post.
     */
    public function edit(Career $job)
    {
        $categories = CareerCategory::orderBy('name')->get();

        $this->seoInfo('Edit Job Post', 'Careers');

        return view('admin.careers.jobs.form', compact('job', 'categories'));
    }

    /**
     * Update the specified job post in storage.
     */
    public function update(SaveJobPostRequest $request, Career $job)
    {
        $this->careerService->saveJobPost($request->validated(), $job);

        return redirect()
            ->route('admin.careers.jobs.index')
            ->with('success', 'Job post updated successfully.');
    }

    /**
     * Remove the specified job post from storage.
     */
    public function destroy(Career $job)
    {
        $this->careerService->deleteJobPost($job);

        return redirect()
            ->route('admin.careers.jobs.index')
            ->with('success', 'Job post deleted successfully.');
    }
}
