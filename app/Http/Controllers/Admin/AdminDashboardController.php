<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliate;
use App\Models\License;
use App\Models\LicenseActivation;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'orders' => Order::count(),
            'revenue' => Order::where('status', 'paid')->sum('total_cents') / 100,
            'licenses' => License::count(),
            'activeLicenses' => License::where('is_active', true)->count(),
            'products' => Product::where('is_active', true)->count(),
            'affiliates' => Affiliate::count(),
            'activations24h' => LicenseActivation::where('created_at', '>=', now()->subDay())->count(),
        ];

        $recentOrders = Order::with(['user', 'product'])
            ->latest()
            ->limit(10)
            ->get();

        $recentActivations = LicenseActivation::with('license')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentActivations'));
    }
}
