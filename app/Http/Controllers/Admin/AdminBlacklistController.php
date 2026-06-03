<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blacklist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminBlacklistController extends Controller
{
    public function index(Request $request): View
    {
        $query = Blacklist::latest();

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('search')) {
            $query->where('value', 'like', '%' . $request->input('search') . '%');
        }

        $entries = $query->paginate(25);
        return view('admin.blacklist.index', compact('entries'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:account_number,broker_server,ip_address,email',
            'value' => 'required|string|max:255|unique:blacklists,value',
            'reason' => 'nullable|string|max:500',
        ]);

        Blacklist::create($validated + ['banned_at' => now()]);

        return back()->with('success', 'Entrada adicionada à blacklist com sucesso.');
    }

    public function destroy(Blacklist $blacklist): RedirectResponse
    {
        $blacklist->delete();
        return back()->with('success', 'Entrada removida da blacklist com sucesso.');
    }
}
