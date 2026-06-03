<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'product'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('stripe_session_id', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($q) => $q->where('email', 'like', "%{$search}%"));
            });
        }

        $orders = $query->paginate(25);
        return view('admin.orders.index', compact('orders'));
    }
}
