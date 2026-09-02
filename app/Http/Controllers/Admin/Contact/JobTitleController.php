<?php

namespace App\Http\Controllers\Admin\Contact;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveJobTitleRequest;
use App\Models\ContactJobTitle;
use App\Services\ContactService;
use Illuminate\Http\Request;

class JobTitleController extends BaseController
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    /**
     * Display listing of job titles.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $titles = ContactJobTitle::select(['id', 'title', 'sort_order', 'status', 'updated_at'])->get();
            return response()->json(['data' => $titles]);
        }

        $this->seoInfo('Job Titles Management', 'Contact Page');

        return view('admin.contact.job_titles.index');
    }

    /**
     * Show form to create job title.
     */
    public function create()
    {
        $this->seoInfo('Add Job Title', 'Contact Page');
        return view('admin.contact.job_titles.form');
    }

    /**
     * Store new job title.
     */
    public function store(SaveJobTitleRequest $request)
    {
        $this->contactService->saveJobTitle($request->validated());

        return redirect()
            ->route('admin.contact.job-titles.index')
            ->with('success', 'Job title created successfully.');
    }

    /**
     * Show form to edit job title.
     */
    public function edit(ContactJobTitle $jobTitle)
    {
        $this->seoInfo('Edit Job Title', 'Contact Page');
        return view('admin.contact.job_titles.form', compact('jobTitle'));
    }

    /**
     * Update job title.
     */
    public function update(SaveJobTitleRequest $request, ContactJobTitle $jobTitle)
    {
        $this->contactService->saveJobTitle($request->validated(), $jobTitle);

        return redirect()
            ->route('admin.contact.job-titles.index')
            ->with('success', 'Job title updated successfully.');
    }

    /**
     * Delete job title.
     */
    public function destroy(ContactJobTitle $jobTitle)
    {
        $this->contactService->deleteJobTitle($jobTitle);

        return redirect()
            ->route('admin.contact.job-titles.index')
            ->with('success', 'Job title deleted successfully.');
    }
}
