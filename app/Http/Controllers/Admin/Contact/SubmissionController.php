<?php

namespace App\Http\Controllers\Admin\Contact;

use App\Http\Controllers\BaseController;
use App\Models\ContactSubmission;
use App\Services\ContactService;
use Illuminate\Http\Request;

class SubmissionController extends BaseController
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    /**
     * Display a listing of submissions.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = ContactSubmission::with(['inquiryType', 'country'])
                ->select([
                    'id',
                    'first_name',
                    'last_name',
                    'business_email',
                    'phone_number',
                    'organization_name',
                    'inquiry_type_id',
                    'country_id',
                    'status',
                    'submitted_at'
                ]);

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('search_value')) {
                $search = $request->search_value;
                $query->where(function($q) use($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('business_email', 'like', "%{$search}%")
                      ->orWhere('phone_number', 'like', "%{$search}%")
                      ->orWhere('organization_name', 'like', "%{$search}%");
                });
            }

            $submissions = $query->latest('submitted_at')->get();

            return response()->json(['data' => $submissions]);
        }

        $this->seoInfo('Contact Submissions', 'Contact Page');

        return view('admin.contact.submissions.index');
    }

    /**
     * Show a submission details.
     */
    public function show(ContactSubmission $submission)
    {
        $submission->load(['inquiryType', 'country', 'industry', 'annualRevenue', 'employeeRange']);
        $this->seoInfo('Submission Details', 'Contact Page');

        return view('admin.contact.submissions.show', compact('submission'));
    }

    /**
     * Update submission status.
     */
    public function updateStatus(Request $request, ContactSubmission $submission)
    {
        $request->validate([
            'status' => 'required|in:New,In Progress,Contacted,Closed'
        ]);

        $this->contactService->updateSubmissionStatus($submission, $request->status);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.'
        ]);
    }

    /**
     * Export submissions to CSV.
     */
    public function export(Request $request)
    {
        $headers = [
            'Content-type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename=contact-submissions-' . date('Y-m-d') . '.csv',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0'
        ];

        $submissions = ContactSubmission::with(['inquiryType', 'country', 'industry', 'annualRevenue', 'employeeRange'])
            ->latest('submitted_at')
            ->get();

        $columns = [
            'ID', 'Inquiry Type', 'First Name', 'Last Name', 'Job Title', 'Business Email', 
            'Country', 'Phone Number', 'Organization Name', 'Industry', 'Annual Revenue', 
            'Employees', 'Message', 'IP Address', 'Submitted At', 'Status'
        ];

        $callback = function() use($submissions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($submissions as $sub) {
                fputcsv($file, [
                    $sub->id,
                    $sub->inquiryType?->title,
                    $sub->first_name,
                    $sub->last_name,
                    $sub->job_title,
                    $sub->business_email,
                    $sub->country?->name,
                    $sub->phone_number,
                    $sub->organization_name,
                    $sub->industry?->name,
                    $sub->annualRevenue?->name,
                    $sub->employeeRange?->name,
                    $sub->message,
                    $sub->ip_address,
                    $sub->submitted_at ? $sub->submitted_at->format('Y-m-d H:i:s') : '',
                    $sub->status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Delete submission.
     */
    public function destroy(ContactSubmission $submission)
    {
        $this->contactService->deleteSubmission($submission);

        return redirect()
            ->route('admin.contact.submissions.index')
            ->with('success', 'Submission deleted successfully.');
    }
}
