<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Drop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class AdminDropController extends Controller
{
    public function index(): View
    {
        $drops = Drop::latest()->paginate(20);
        return view('admin.drops.index', compact('drops'));
    }

    public function create(): View
    {
        return view('admin.drops.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'drop_date' => 'required|date',
            'file' => 'nullable|file|max:51200',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('drops', 'public');
        }

        Drop::create($validated);

        return redirect()->route('admin.drops.index')->with('success', 'Drop criado com sucesso.');
    }

    public function edit(Drop $drop): View
    {
        return view('admin.drops.edit', compact('drop'));
    }

    public function update(Request $request, Drop $drop): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'drop_date' => 'required|date',
            'file' => 'nullable|file|max:51200',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('file')) {
            if ($drop->file_path) {
                Storage::disk('public')->delete($drop->file_path);
            }
            $validated['file_path'] = $request->file('file')->store('drops', 'public');
        }

        $drop->update($validated);

        return redirect()->route('admin.drops.index')->with('success', 'Drop atualizado com sucesso.');
    }

    public function destroy(Drop $drop): RedirectResponse
    {
        if ($drop->file_path) {
            Storage::disk('public')->delete($drop->file_path);
        }
        $drop->delete();
        return redirect()->route('admin.drops.index')->with('success', 'Drop eliminado com sucesso.');
    }
}
