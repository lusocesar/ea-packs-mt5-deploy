<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class LibraryController extends Controller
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

        return view('library', compact('user', 'orders', 'licenses'));
    }
}
