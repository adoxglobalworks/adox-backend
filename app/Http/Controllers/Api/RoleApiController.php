<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InsightRole;
use Illuminate\Http\JsonResponse;

class RoleApiController extends Controller
{
    /**
     * Get a list of active insight target roles.
     *
     * GET /api/insights/roles
     */
    public function index(): JsonResponse
    {
        $roles = InsightRole::active()->orderBy('name')->get();

        return response()->json([
            'status' => 'success',
            'data'   => $roles
        ]);
    }
}
