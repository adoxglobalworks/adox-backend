<?php

namespace App\Http\Controllers\Admin\Contact;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveRevenueRangeRequest;
use App\Models\ContactRevenueRange;
use App\Services\ContactService;
use Illuminate\Http\Request;

class RevenueRangeController extends BaseController
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    /**
     * Display listing of revenue ranges.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $ranges = ContactRevenueRange::select(['id', 'name', 'sort_order', 'status', 'updated_at'])->get();
            return response()->json(['data' => $ranges]);
        }

        $this->seoInfo('Revenue Ranges Management', 'Contact Page');

        return view('admin.contact.revenue_ranges.index');
    }

    /**
     * Show form to create revenue range.
     */
    public function create()
    {
        $this->seoInfo('Add Revenue Range', 'Contact Page');
        return view('admin.contact.revenue_ranges.form');
    }

    /**
     * Store new revenue range.
     */
    public function store(SaveRevenueRangeRequest $request)
    {
        $this->contactService->saveRevenueRange($request->validated());

        return redirect()
            ->route('admin.contact.revenue-ranges.index')
            ->with('success', 'Revenue range created successfully.');
    }

    /**
     * Show form to edit revenue range.
     */
    public function edit(ContactRevenueRange $revenueRange)
    {
        $this->seoInfo('Edit Revenue Range', 'Contact Page');
        return view('admin.contact.revenue_ranges.form', compact('revenueRange'));
    }

    /**
     * Update revenue range.
     */
    public function update(SaveRevenueRangeRequest $request, ContactRevenueRange $revenueRange)
    {
        $this->contactService->saveRevenueRange($request->validated(), $revenueRange);

        return redirect()
            ->route('admin.contact.revenue-ranges.index')
            ->with('success', 'Revenue range updated successfully.');
    }

    /**
     * Delete revenue range.
     */
    public function destroy(ContactRevenueRange $revenueRange)
    {
        $this->contactService->deleteRevenueRange($revenueRange);

        return redirect()
            ->route('admin.contact.revenue-ranges.index')
            ->with('success', 'Revenue range deleted successfully.');
    }
}
