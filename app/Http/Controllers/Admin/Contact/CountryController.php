<?php

namespace App\Http\Controllers\Admin\Contact;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveContactCountryRequest;
use App\Models\ContactCountry;
use App\Services\ContactService;
use Illuminate\Http\Request;

class CountryController extends BaseController
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    /**
     * Display listing of countries.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $countries = ContactCountry::select(['id', 'name', 'phone_code', 'sort_order', 'status', 'updated_at'])->get();
            return response()->json(['data' => $countries]);
        }

        $this->seoInfo('Countries Management', 'Contact Page');

        return view('admin.contact.countries.index');
    }

    /**
     * Show form to create country.
     */
    public function create()
    {
        $this->seoInfo('Add Country', 'Contact Page');
        return view('admin.contact.countries.form');
    }

    /**
     * Store new country.
     */
    public function store(SaveContactCountryRequest $request)
    {
        $this->contactService->saveCountry($request->validated());

        return redirect()
            ->route('admin.contact.countries.index')
            ->with('success', 'Country created successfully.');
    }

    /**
     * Show form to edit country.
     */
    public function edit(ContactCountry $country)
    {
        $this->seoInfo('Edit Country', 'Contact Page');
        return view('admin.contact.countries.form', compact('country'));
    }

    /**
     * Update country.
     */
    public function update(SaveContactCountryRequest $request, ContactCountry $country)
    {
        $this->contactService->saveCountry($request->validated(), $country);

        return redirect()
            ->route('admin.contact.countries.index')
            ->with('success', 'Country updated successfully.');
    }

    /**
     * Delete country.
     */
    public function destroy(ContactCountry $country)
    {
        $this->contactService->deleteCountry($country);

        return redirect()
            ->route('admin.contact.countries.index')
            ->with('success', 'Country deleted successfully.');
    }
}
