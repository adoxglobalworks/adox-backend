<?php

namespace App\Http\Controllers\Admin\Contact;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveContactInformationRequest;
use App\Models\ContactInformation;
use App\Services\ContactService;
use Illuminate\Http\Request;

class ContactInfoController extends BaseController
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    /**
     * Display listing of contact information entries.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $contacts = ContactInformation::select(['id', 'office_name', 'office_address', 'phone_number', 'email_address', 'sort_order', 'status', 'updated_at'])->get();
            return response()->json(['data' => $contacts]);
        }

        $this->seoInfo('Contact Information Management', 'Contact Page');

        return view('admin.contact.info.index');
    }

    /**
     * Show form to create contact info.
     */
    public function create()
    {
        $this->seoInfo('Add Office Contact', 'Contact Page');
        return view('admin.contact.info.form');
    }

    /**
     * Store new contact info.
     */
    public function store(SaveContactInformationRequest $request)
    {
        $this->contactService->saveContactInfo($request->validated());

        return redirect()
            ->route('admin.contact.details.index')
            ->with('success', 'Office contact created successfully.');
    }

    /**
     * Show form to edit contact info.
     */
    public function edit(ContactInformation $detail)
    {
        $this->seoInfo('Edit Office Contact', 'Contact Page');
        return view('admin.contact.info.form', ['info' => $detail]);
    }

    /**
     * Update contact info.
     */
    public function update(SaveContactInformationRequest $request, ContactInformation $detail)
    {
        $this->contactService->saveContactInfo($request->validated(), $detail);

        return redirect()
            ->route('admin.contact.details.index')
            ->with('success', 'Office contact updated successfully.');
    }

    /**
     * Delete contact info.
     */
    public function destroy(ContactInformation $detail)
    {
        $this->contactService->deleteContactInfo($detail);

        return redirect()
            ->route('admin.contact.details.index')
            ->with('success', 'Office contact deleted successfully.');
    }
}
