<?php

namespace App\Http\Controllers\Admin\Contact;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveContactIndustryRequest;
use App\Models\ContactIndustry;
use App\Services\ContactService;
use Illuminate\Http\Request;

class IndustryController extends BaseController
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    /**
     * Display listing of industries.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $industries = ContactIndustry::select(['id', 'name', 'sort_order', 'status', 'updated_at'])->get();
            return response()->json(['data' => $industries]);
        }

        $this->seoInfo('Industries Management', 'Contact Page');

        return view('admin.contact.industries.index');
    }

    /**
     * Show form to create industry.
     */
    public function create()
    {
        $this->seoInfo('Add Industry', 'Contact Page');
        return view('admin.contact.industries.form');
    }

    /**
     * Store new industry.
     */
    public function store(SaveContactIndustryRequest $request)
    {
        $this->contactService->saveIndustry($request->validated());

        return redirect()
            ->route('admin.contact.industries.index')
            ->with('success', 'Industry created successfully.');
    }

    /**
     * Show form to edit industry.
     */
    public function edit(ContactIndustry $industry)
    {
        $this->seoInfo('Edit Industry', 'Contact Page');
        return view('admin.contact.industries.form', compact('industry'));
    }

    /**
     * Update industry.
     */
    public function update(SaveContactIndustryRequest $request, ContactIndustry $industry)
    {
        $this->contactService->saveIndustry($request->validated(), $industry);

        return redirect()
            ->route('admin.contact.industries.index')
            ->with('success', 'Industry updated successfully.');
    }

    /**
     * Delete industry.
     */
    public function destroy(ContactIndustry $industry)
    {
        $this->contactService->deleteIndustry($industry);

        return redirect()
            ->route('admin.contact.industries.index')
            ->with('success', 'Industry deleted successfully.');
    }
}
