<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $orders = $user->orders()
            ->with('product')
            ->where('status', 'paid')
            ->latest()
            ->get();

        $licenses = $user->licenses()
            ->with('product')
            ->latest()
            ->get();

        $stats = [
            'purchases' => $orders->count(),
            'downloads' => 0,
            'days_since_registration' => intval($user->created_at->diffInDays(now())),
            'active_license' => $orders->isNotEmpty(),
        ];

        return view('dashboard', compact('user', 'stats', 'orders', 'licenses'));
    }
}
