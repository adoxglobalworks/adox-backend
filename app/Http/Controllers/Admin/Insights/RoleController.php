<?php

namespace App\Http\Controllers\Admin\Insights;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveRoleRequest;
use App\Models\InsightRole;
use App\Services\InsightService;

class RoleController extends BaseController
{
    protected InsightService $insightService;

    public function __construct(InsightService $insightService)
    {
        $this->insightService = $insightService;
    }

    /**
     * Display a listing of roles.
     */
    public function index()
    {
        $roles = InsightRole::all();

        $this->seoInfo('Roles', 'Insights Management');

        return view('admin.insights.roles.index', compact('roles'));
    }

    /**
     * Store a newly created role.
     */
    public function store(SaveRoleRequest $request)
    {
        $this->insightService->saveRole($request->validated());

        return redirect()
            ->route('admin.insights.roles.index')
            ->with('success', 'Role created successfully.');
    }

    /**
     * Update the specified role.
     */
    public function update(SaveRoleRequest $request, InsightRole $role)
    {
        $this->insightService->saveRole($request->validated(), $role);

        return redirect()
            ->route('admin.insights.roles.index')
            ->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified role.
     */
    public function destroy(InsightRole $role)
    {
        $role->delete();

        return redirect()
            ->route('admin.insights.roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}
