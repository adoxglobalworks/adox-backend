<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveContactInfoRequest;
use App\Models\CareerContactInformation;
use App\Services\CareerService;
use Illuminate\Http\Request;

class ContactInfoController extends BaseController
{
    protected CareerService $careerService;

    public function __construct(CareerService $careerService)
    {
        $this->careerService = $careerService;
    }

    /**
     * Display a listing of contact offices.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $contacts = CareerContactInformation::select([
                'id',
                'office_name',
                'address',
                'phone',
                'email',
                'sort_order',
                'status',
                'updated_at'
            ])->get();

            return response()->json(['data' => $contacts]);
        }

        $this->seoInfo('Contact Information Management', 'Careers');

        return view('admin.careers.contacts.index');
    }

    /**
     * Show the form for creating a new contact info.
     */
    public function create()
    {
        $this->seoInfo('Add New Office Contact', 'Careers');

        return view('admin.careers.contacts.form');
    }

    /**
     * Store a newly created contact info in storage.
     */
    public function store(SaveContactInfoRequest $request)
    {
        $this->careerService->saveContactInfo($request->validated());

        return redirect()
            ->route('admin.careers.contacts.index')
            ->with('success', 'Office contact created successfully.');
    }

    /**
     * Show the form for editing the specified contact info.
     */
    public function edit(CareerContactInformation $contact)
    {
        $this->seoInfo('Edit Office Contact', 'Careers');

        return view('admin.careers.contacts.form', compact('contact'));
    }

    /**
     * Update the specified contact info in storage.
     */
    public function update(SaveContactInfoRequest $request, CareerContactInformation $contact)
    {
        $this->careerService->saveContactInfo($request->validated(), $contact);

        return redirect()
            ->route('admin.careers.contacts.index')
            ->with('success', 'Office contact updated successfully.');
    }

    /**
     * Remove the specified contact info from storage.
     */
    public function destroy(CareerContactInformation $contact)
    {
        $this->careerService->deleteContactInfo($contact);

        return redirect()
            ->route('admin.careers.contacts.index')
            ->with('success', 'Office contact deleted successfully.');
    }
}
