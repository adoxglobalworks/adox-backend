<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveResourceRequest;
use App\Models\CareerResource;
use App\Services\CareerService;
use Illuminate\Http\Request;

class ResourceController extends BaseController
{
    protected CareerService $careerService;

    public function __construct(CareerService $careerService)
    {
        $this->careerService = $careerService;
    }

    /**
     * Display a listing of resources.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $resources = CareerResource::select([
                'id',
                'title',
                'description',
                'button_text',
                'button_url',
                'sort_order',
                'status',
                'updated_at'
            ])->get();

            return response()->json(['data' => $resources]);
        }

        $this->seoInfo('Resources Management', 'Careers');

        return view('admin.careers.resources.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->seoInfo('Add New Resource', 'Careers');

        return view('admin.careers.resources.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaveResourceRequest $request)
    {
        $this->careerService->saveResource($request->validated());

        return redirect()
            ->route('admin.careers.resources.index')
            ->with('success', 'Resource created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CareerResource $resource)
    {
        $this->seoInfo('Edit Resource', 'Careers');

        return view('admin.careers.resources.form', compact('resource'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SaveResourceRequest $request, CareerResource $resource)
    {
        $this->careerService->saveResource($request->validated(), $resource);

        return redirect()
            ->route('admin.careers.resources.index')
            ->with('success', 'Resource updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CareerResource $resource)
    {
        $this->careerService->deleteResource($resource);

        return redirect()
            ->route('admin.careers.resources.index')
            ->with('success', 'Resource deleted successfully.');
    }
}
