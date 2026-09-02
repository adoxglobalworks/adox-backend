<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\CareerApplication;
use App\Services\CareerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends BaseController
{
    protected CareerService $careerService;

    public function __construct(CareerService $careerService)
    {
        $this->careerService = $careerService;
    }

    /**
     * Display a listing of job applications.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $apps = CareerApplication::with('career')->select([
                'id',
                'career_id',
                'full_name',
                'email',
                'phone',
                'status',
                'created_at'
            ])->get()->map(function ($app) {
                return [
                    'id'           => $app->id,
                    'candidate'    => $app->full_name,
                    'position'     => $app->career ? $app->career->title : 'Unknown Position',
                    'email'        => $app->email,
                    'phone'        => $app->phone,
                    'status'       => $app->status,
                    'applied_date' => $app->created_at ? $app->created_at->format('Y-m-d') : null
                ];
            });

            return response()->json(['data' => $apps]);
        }

        $this->seoInfo('Applications Management', 'Careers');

        return view('admin.careers.applications.index');
    }

    /**
     * Display candidate application detail.
     */
    public function show(CareerApplication $application)
    {
        $application->load('career');

        $this->seoInfo('Application Detail - ' . $application->full_name, 'Careers');

        return view('admin.careers.applications.show', compact('application'));
    }

    /**
     * Update application candidate status.
     * 
     * PATCH /admin/careers/applications/{application}/status
     */
    public function updateStatus(Request $request, CareerApplication $application)
    {
        $request->validate([
            'status' => 'required|in:New,Reviewed,Shortlisted,Rejected,Hired'
        ]);

        $this->careerService->updateApplicationStatus($application, $request->input('status'));

        return redirect()
            ->route('admin.careers.applications.show', $application->id)
            ->with('success', 'Application status updated successfully.');
    }

    /**
     * Download candidate resume file.
     * 
     * GET /admin/careers/applications/{application}/download
     */
    public function downloadResume(CareerApplication $application)
    {
        if (!$application->resume) {
            return redirect()->back()->with('error', 'Resume file not found for this candidate.');
        }

        $filePath = 'resumes/' . $application->resume;
        if (!Storage::disk('public')->exists($filePath)) {
            return redirect()->back()->with('error', 'The file does not exist on the server.');
        }

        return Storage::disk('public')->download($filePath, str_replace(' ', '_', $application->full_name) . '_Resume');
    }

    /**
     * Remove the specified application from storage.
     */
    public function destroy(CareerApplication $application)
    {
        $this->careerService->deleteApplication($application);

        return redirect()
            ->route('admin.careers.applications.index')
            ->with('success', 'Application deleted successfully.');
    }
}
