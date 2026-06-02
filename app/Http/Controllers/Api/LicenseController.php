<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blacklist;
use App\Models\License;
use App\Models\LicenseActivation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LicenseController extends Controller
{
    /**
     * Validate a license key against an MT5 account number and product.
     */
    public function validate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'license_key' => 'required|string|max:100',
            'account_number' => 'required|string|max:20',
            'broker_server' => 'nullable|string|max:100',
            'product_id' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Parâmetros inválidos',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Check blacklist
        $banned = Blacklist::check([
            'account_number' => $request->input('account_number'),
            'broker_server' => $request->input('broker_server'),
        ]);

        if ($banned) {
            return response()->json([
                'status' => 'banned',
                'message' => 'Conta ou broker banido permanentemente do sistema',
                'banned_type' => $banned['type'],
                'banned_value' => $banned['value'],
            ]);
        }

        $license = License::where('license_key', $request->input('license_key'))
            ->where('is_active', true)
            ->with('product')
            ->first();

        if (! $license) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Licença não encontrada ou revogada',
            ]);
        }

        if ($license->is_expired) {
            return response()->json([
                'status' => 'expired',
                'message' => 'Licença expirada',
                'expires_at' => $license->expires_at?->toIso8601String(),
            ]);
        }

        // Check product matches
        if ((string) $license->product_id !== $request->input('product_id')) {
            LicenseActivation::create([
                'license_id' => $license->id,
                'account_number' => $request->input('account_number'),
                'ip_address' => $request->ip(),
                'status' => 'rejected',
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'status' => 'invalid_product',
                'message' => 'Produto não corresponde a esta licença',
            ]);
        }

        // Check if account number is authorized
        $authorizedAccounts = $license->account_numbers ?? [];
        $requestedAccount = $request->input('account_number');

        if (! in_array($requestedAccount, $authorizedAccounts, true)) {
            LicenseActivation::create([
                'license_id' => $license->id,
                'account_number' => $requestedAccount,
                'ip_address' => $request->ip(),
                'status' => 'rejected',
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'status' => 'invalid_account',
                'message' => 'Conta MT5 não autorizada para esta licença',
                'authorized_accounts' => $authorizedAccounts,
            ]);
        }

        // Check broker if configured
        $authorizedBrokers = $license->broker_servers ?? [];
        $requestedBroker = $request->input('broker_server');

        if (! empty($authorizedBrokers) && ! empty($requestedBroker)) {
            $brokerValid = false;
            foreach ($authorizedBrokers as $broker) {
                if (str_contains($requestedBroker, $broker)) {
                    $brokerValid = true;
                    break;
                }
            }

            if (! $brokerValid) {
                LicenseActivation::create([
                    'license_id' => $license->id,
                    'account_number' => $requestedAccount,
                    'ip_address' => $request->ip(),
                    'status' => 'rejected',
                    'user_agent' => $request->userAgent(),
                ]);

                return response()->json([
                    'status' => 'invalid_broker',
                    'message' => 'Broker/servidor não autorizado para esta licença',
                    'authorized_brokers' => $authorizedBrokers,
                ]);
            }
        }

        // Update last seen
        $license->update(['last_seen_at' => now()]);

        // Log activation
        LicenseActivation::create([
            'license_id' => $license->id,
            'account_number' => $requestedAccount,
            'ip_address' => $request->ip(),
            'status' => 'validated',
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'status' => 'valid',
            'message' => 'Licença válida',
            'expires_at' => $license->expires_at?->toIso8601String(),
            'product' => $license->product->localized_name ?? $license->product->name,
        ]);
    }

    /**
     * Activate a license on a new account (first time only, pre-build check).
     */
    public function activate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'license_key' => 'required|string|max:100',
            'account_number' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Parâmetros inválidos',
            ], 422);
        }

        // Check blacklist
        $banned = Blacklist::check([
            'account_number' => $request->input('account_number'),
        ]);

        if ($banned) {
            return response()->json([
                'status' => 'banned',
                'message' => 'Conta banida permanentemente do sistema',
                'banned_type' => $banned['type'],
                'banned_value' => $banned['value'],
            ]);
        }

        $license = License::where('license_key', $request->input('license_key'))
            ->where('is_active', true)
            ->first();

        if (! $license) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Licença não encontrada',
            ]);
        }

        $authorizedAccounts = $license->account_numbers ?? [];
        $requestedAccount = $request->input('account_number');

        // Already activated on a different account?
        if (! empty($authorizedAccounts) && ! in_array($requestedAccount, $authorizedAccounts, true)) {
            return response()->json([
                'status' => 'already_activated',
                'message' => 'Licença já ativada noutra(s) conta(s)',
                'authorized_accounts' => $authorizedAccounts,
            ]);
        }

        // Add account if not already present
        if (! in_array($requestedAccount, $authorizedAccounts, true)) {
            $authorizedAccounts[] = $requestedAccount;
            $license->update([
                'account_numbers' => $authorizedAccounts,
                'activated_at' => now(),
            ]);
        }

        return response()->json([
            'status' => 'activated',
            'message' => 'Licença ativada com sucesso',
        ]);
    }

    /**
     * Revoke a license (admin only).
     */
    public function revoke(Request $request, string $licenseKey): JsonResponse
    {
        $license = License::where('license_key', $licenseKey)->first();

        if (! $license) {
            return response()->json(['status' => 'not_found'], 404);
        }

        $license->update([
            'is_active' => false,
        ]);

        return response()->json([
            'status' => 'revoked',
            'message' => 'Licença revogada com sucesso',
            'license_key' => $license->license_key,
        ]);
    }

    /**
     * Get license status (for debugging/admin).
     */
    public function status(Request $request, string $licenseKey): JsonResponse
    {
        $license = License::where('license_key', $licenseKey)
            ->with(['product', 'activations' => fn($q) => $q->latest()->limit(10)])
            ->first();

        if (! $license) {
            return response()->json(['status' => 'not_found'], 404);
        }

        return response()->json([
            'license_key' => $license->license_key,
            'is_active' => $license->is_active,
            'is_expired' => $license->is_expired,
            'account_numbers' => $license->account_numbers,
            'activated_at' => $license->activated_at?->toIso8601String(),
            'expires_at' => $license->expires_at?->toIso8601String(),
            'last_seen_at' => $license->last_seen_at?->toIso8601String(),
            'product' => $license->product->localized_name ?? $license->product->name,
            'recent_activations' => $license->activations->map(fn($a) => [
                'account' => $a->account_number,
                'status' => $a->status,
                'ip' => $a->ip_address,
                'at' => $a->created_at->toIso8601String(),
            ]),
        ]);
    }
}
