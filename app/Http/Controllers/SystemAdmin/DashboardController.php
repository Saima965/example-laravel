<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $organizationCount = Organization::where('status', 'approved')->count();
        $pendingCount = Organization::where('status', 'pending')->count();
        $userCount = User::count();

        return view('system-admin.dashboard', compact(
            'organizationCount',
            'pendingCount',
            'userCount'
        ));
    }
}
