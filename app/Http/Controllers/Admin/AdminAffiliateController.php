<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAffiliateController extends Controller
{
    public function index(Request $request): View
    {
        $query = Affiliate::with(['user', 'referrals'])->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', fn ($q) => $q->where('email', 'like', "%{$search}%"));
        }

        $affiliates = $query->paginate(25);
        return view('admin.affiliates.index', compact('affiliates'));
    }
}
