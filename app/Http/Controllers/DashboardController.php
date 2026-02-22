<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $this->checkPermission('manage_dashboard');

        $stats = [
            'users_count' => User::count(),
        ];

        return view('dashboard', compact('stats'));
    }

    public function getStats()
    {
        $this->checkPermission('manage_dashboard');

        return response()->json([
            'users_count' => User::count(),
        ]);
    }
}
