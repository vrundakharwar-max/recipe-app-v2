<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();

        $totalChefs = User::where('role','chef')->count();

        $totalAdmins = User::where('role','admin')->count();

        $blockedUsers = User::where('is_blocked',1)->count();

        $latestUsers = User::latest()
                            ->take(5)
                            ->get();

        return view('admin.dashboard',
            compact(
                'totalUsers',
                'totalChefs',
                'totalAdmins',
                'blockedUsers',
                'latestUsers'
            ));
    }
}