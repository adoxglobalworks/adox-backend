<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;

class DashboardController extends BaseController
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $this->seoInfo('Dashboard', 'Admin Panel');

        return view('admin.dashboard', [
            'user' => auth()->user(),
        ]);
    }
}
