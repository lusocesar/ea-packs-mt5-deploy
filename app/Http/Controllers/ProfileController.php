<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\LicenseActivation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])->with('status', 'profile-updated');
    }

    /**
     * Export user's personal data (GDPR portability).
     */
    public function export(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();
        $licenses = $user->licenses()->with('product')->get();
        $activations = LicenseActivation::whereIn('license_id', $licenses->pluck('id'))->get();

        return response()->json([
            'export_date' => now()->toIso8601String(),
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at?->toIso8601String(),
                'created_at' => $user->created_at->toIso8601String(),
            ],
            'licenses' => $licenses->map(fn($l) => [
                'license_key' => $l->license_key,
                'product' => $l->product->name ?? null,
                'account_numbers' => $l->account_numbers,
                'broker_servers' => $l->broker_servers,
                'is_active' => $l->is_active,
                'activated_at' => $l->activated_at?->toIso8601String(),
                'expires_at' => $l->expires_at?->toIso8601String(),
            ]),
            'activations' => $activations->map(fn($a) => [
                'account_number' => $a->account_number,
                'status' => $a->status,
                'ip_address' => $a->ip_address,
                'created_at' => $a->created_at->toIso8601String(),
            ]),
        ], 200, ['Content-Disposition' => 'attachment; filename="gdpr-export-'.$user->id.'.json"']);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::route('home', ['locale' => app()->getLocale()]);
    }
}
