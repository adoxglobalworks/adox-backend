<?php

namespace App\Http\Controllers\Admin\Contact;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveEmployeeRangeRequest;
use App\Models\ContactEmployeeRange;
use App\Services\ContactService;
use Illuminate\Http\Request;

class EmployeeRangeController extends BaseController
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    /**
     * Display listing of employee ranges.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $ranges = ContactEmployeeRange::select(['id', 'name', 'sort_order', 'status', 'updated_at'])->get();
            return response()->json(['data' => $ranges]);
        }

        $this->seoInfo('Employee Ranges Management', 'Contact Page');

        return view('admin.contact.employee_ranges.index');
    }

    /**
     * Show form to create employee range.
     */
    public function create()
    {
        $this->seoInfo('Add Employee Range', 'Contact Page');
        return view('admin.contact.employee_ranges.form');
    }

    /**
     * Store new employee range.
     */
    public function store(SaveEmployeeRangeRequest $request)
    {
        $this->contactService->saveEmployeeRange($request->validated());

        return redirect()
            ->route('admin.contact.employee-ranges.index')
            ->with('success', 'Employee range created successfully.');
    }

    /**
     * Show form to edit employee range.
     */
    public function edit(ContactEmployeeRange $employeeRange)
    {
        $this->seoInfo('Edit Employee Range', 'Contact Page');
        return view('admin.contact.employee_ranges.form', compact('employeeRange'));
    }

    /**
     * Update employee range.
     */
    public function update(SaveEmployeeRangeRequest $request, ContactEmployeeRange $employeeRange)
    {
        $this->contactService->saveEmployeeRange($request->validated(), $employeeRange);

        return redirect()
            ->route('admin.contact.employee-ranges.index')
            ->with('success', 'Employee range updated successfully.');
    }

    /**
     * Delete employee range.
     */
    public function destroy(ContactEmployeeRange $employeeRange)
    {
        $this->contactService->deleteEmployeeRange($employeeRange);

        return redirect()
            ->route('admin.contact.employee-ranges.index')
            ->with('success', 'Employee range deleted successfully.');
    }
}
