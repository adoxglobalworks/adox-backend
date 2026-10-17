<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveCapabilityRequest;
use App\Models\Capability;
use App\Models\Insight;
use App\Models\Partner;
use App\Services\CapabilityService;
use Illuminate\Http\Request;

class CapabilityController extends BaseController
{
    protected CapabilityService $capabilityService;

    public function __construct(CapabilityService $capabilityService)
    {
        $this->capabilityService = $capabilityService;
    }

    /**
     * Display a listing of capabilities.
     */
    public function index(Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {
            $capabilities = Capability::select([
                'id',
                'featured_image',
                'name',
                'slug',
                'status',
                'show_in_frontend',
                'capability_type',
                'sort_order',
                'updated_at'
            ])->orderBy('sort_order', 'asc')->get();

            return response()->json(['data' => $capabilities]);
        }

        $this->seoInfo('Capabilities', 'CMS');

        return view('admin.capabilities.index');
    }

    /**
     * Show the form for creating a new capability.
     */
    public function create()
    {
        $insights = Insight::published()->orderBy('title')->get();
        $partners = Partner::orderBy('name')->get();

        $this->seoInfo('Add New Capability', 'CMS');

        return view('admin.capabilities.form', compact('insights', 'partners'));
    }

    /**
     * Store a newly created capability.
     */
    public function store(SaveCapabilityRequest $request)
    {
        $this->capabilityService->saveCapability($request->validated());

        return redirect()
            ->route('admin.capabilities.index')
            ->with('success', 'Capability created successfully.');
    }

    /**
     * Show the form for editing the specified capability.
     */
    public function edit(Capability $capability)
    {
        $capability->load([
            'challenges',
            'features',
            'useCases.items',
            'processSteps',
            'benefits',
            'contentBlocks',
            'quote',
            'contactCta',
            'faqs',
            'partners',
            'insights'
        ]);

        $insights = Insight::published()->orderBy('title')->get();
        $partners = Partner::orderBy('name')->get();

        $this->seoInfo('Edit Capability', 'CMS');

        return view('admin.capabilities.form', compact('capability', 'insights', 'partners'));
    }

    /**
     * Update the specified capability.
     */
    public function update(SaveCapabilityRequest $request, Capability $capability)
    {
        $this->capabilityService->saveCapability($request->validated(), $capability);

        return redirect()
            ->route('admin.capabilities.index')
            ->with('success', 'Capability updated successfully.');
    }

    /**
     * Remove the specified capability.
     */
    public function destroy(Capability $capability)
    {
        $this->capabilityService->deleteCapability($capability);

        return redirect()
            ->route('admin.capabilities.index')
            ->with('success', 'Capability deleted successfully.');
    }

    /**
     * Clone the specified capability.
     */
    public function clone(Capability $capability)
    {
        $cloned = $this->capabilityService->cloneCapability($capability);

        return redirect()
            ->route('admin.capabilities.index')
            ->with('success', 'Capability "' . $capability->name . '" cloned successfully as "' . $cloned->name . '".');
    }
}
