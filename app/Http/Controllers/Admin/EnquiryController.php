<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnquiryController extends BaseController
{
    public const STATUSES = ['new', 'in_progress', 'contacted', 'closed'];

    public function index(Request $request): View
    {
        $this->seoInfo('Enquiries', 'Manage website enquiries');

        $query = Enquiry::query()->orderByDesc('submitted_at')->orderByDesc('created_at');

        if ($request->filled('status') && in_array($request->string('status')->toString(), self::STATUSES, true)) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('service', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $enquiries = $query->paginate(20)->withQueryString();

        return view('admin.enquiries.index', [
            'enquiries' => $enquiries,
            'statuses'  => self::STATUSES,
        ]);
    }

    public function show(Enquiry $enquiry): View
    {
        $this->seoInfo('Enquiry Details', 'View website enquiry');

        return view('admin.enquiries.show', [
            'enquiry'  => $enquiry,
            'statuses' => self::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        $enquiry->update(['status' => $validated['status']]);

        return back()->with('success', 'Enquiry status updated.');
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()
            ->route('admin.enquiries.index')
            ->with('success', 'Enquiry deleted successfully.');
    }
}
