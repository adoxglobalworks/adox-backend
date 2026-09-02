<?php

namespace App\Http\Controllers\Admin\Contact;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveContactResourceRequest;
use App\Models\ContactResource;
use App\Services\ContactService;
use Illuminate\Http\Request;

class ResourceController extends BaseController
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    /**
     * Display listing of sidebar resources.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $resources = ContactResource::select(['id', 'title', 'description', 'button_text', 'button_url', 'sort_order', 'status', 'updated_at'])->get();
            return response()->json(['data' => $resources]);
        }

        $this->seoInfo('Sidebar Resources Management', 'Contact Page');

        return view('admin.contact.resources.index');
    }

    /**
     * Show form to create resource.
     */
    public function create()
    {
        $this->seoInfo('Add New Resource', 'Contact Page');
        return view('admin.contact.resources.form');
    }

    /**
     * Store new resource.
     */
    public function store(SaveContactResourceRequest $request)
    {
        $this->contactService->saveResource($request->validated());

        return redirect()
            ->route('admin.contact.resources.index')
            ->with('success', 'Sidebar resource created successfully.');
    }

    /**
     * Show form to edit resource.
     */
    public function edit(ContactResource $resource)
    {
        $this->seoInfo('Edit Sidebar Resource', 'Contact Page');
        return view('admin.contact.resources.form', compact('resource'));
    }

    /**
     * Update resource.
     */
    public function update(SaveContactResourceRequest $request, ContactResource $resource)
    {
        $this->contactService->saveResource($request->validated(), $resource);

        return redirect()
            ->route('admin.contact.resources.index')
            ->with('success', 'Sidebar resource updated successfully.');
    }

    /**
     * Delete resource.
     */
    public function destroy(ContactResource $resource)
    {
        $this->contactService->deleteResource($resource);

        return redirect()
            ->route('admin.contact.resources.index')
            ->with('success', 'Sidebar resource deleted successfully.');
    }
}
