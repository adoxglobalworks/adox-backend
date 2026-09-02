<?php

namespace App\Http\Controllers\Admin\Contact;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveInquiryTypeRequest;
use App\Models\ContactInquiryType;
use App\Services\ContactService;
use Illuminate\Http\Request;

class InquiryTypeController extends BaseController
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    /**
     * Display a listing of inquiry types.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $types = ContactInquiryType::select(['id', 'title', 'sort_order', 'status', 'updated_at'])->get();
            return response()->json(['data' => $types]);
        }

        $this->seoInfo('Inquiry Types Management', 'Contact Page');

        return view('admin.contact.inquiry_types.index');
    }

    /**
     * Show form to create inquiry type.
     */
    public function create()
    {
        $this->seoInfo('Add Inquiry Type', 'Contact Page');
        return view('admin.contact.inquiry_types.form');
    }

    /**
     * Store new inquiry type.
     */
    public function store(SaveInquiryTypeRequest $request)
    {
        $this->contactService->saveInquiryType($request->validated());

        return redirect()
            ->route('admin.contact.inquiry-types.index')
            ->with('success', 'Inquiry type created successfully.');
    }

    /**
     * Show form to edit inquiry type.
     */
    public function edit(ContactInquiryType $inquiryType)
    {
        $this->seoInfo('Edit Inquiry Type', 'Contact Page');
        return view('admin.contact.inquiry_types.form', compact('inquiryType'));
    }

    /**
     * Update inquiry type.
     */
    public function update(SaveInquiryTypeRequest $request, ContactInquiryType $inquiryType)
    {
        $this->contactService->saveInquiryType($request->validated(), $inquiryType);

        return redirect()
            ->route('admin.contact.inquiry-types.index')
            ->with('success', 'Inquiry type updated successfully.');
    }

    /**
     * Delete inquiry type.
     */
    public function destroy(ContactInquiryType $inquiryType)
    {
        $this->contactService->deleteInquiryType($inquiryType);

        return redirect()
            ->route('admin.contact.inquiry-types.index')
            ->with('success', 'Inquiry type deleted successfully.');
    }
}
