<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\License;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminLicenseController extends Controller
{
    public function index(Request $request): View
    {
        $query = License::with(['user', 'product'])->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('license_key', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($q) => $q->where('email', 'like', "%{$search}%"));
            });
        }

        $licenses = $query->paginate(25);
        return view('admin.licenses.index', compact('licenses'));
    }

    public function show(License $license): View
    {
        $license->load(['user', 'product', 'activations' => fn ($q) => $q->latest()->limit(50)]);
        return view('admin.licenses.show', compact('license'));
    }

    public function revoke(License $license): RedirectResponse
    {
        $license->update(['is_active' => false]);
        return back()->with('success', 'Licença revogada com sucesso.');
    }

    public function reactivate(License $license): RedirectResponse
    {
        $license->update(['is_active' => true]);
        return back()->with('success', 'Licença reativada com sucesso.');
    }
}
