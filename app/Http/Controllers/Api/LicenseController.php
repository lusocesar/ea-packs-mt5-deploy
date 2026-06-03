<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blacklist;
use App\Models\License;
use App\Models\LicenseActivation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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
                's' => 'x',
                'm' => 'Parâmetros inválidos',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Check blacklist
        $banned = Blacklist::check([
            'account_number' => $request->input('account_number'),
            'broker_server' => $request->input('broker_server'),
        ]);

        if ($banned) {
            Log::warning('License validation: blacklist hit', [
                'type' => $banned['type'],
                'value' => $banned['value'],
                'ip' => $request->ip(),
            ]);
            return response()->json([
                's' => 'b',
                'm' => 'Conta ou broker banido permanentemente do sistema',
            ]);
        }

        $license = License::where('license_key', $request->input('license_key'))
            ->with('product')
            ->first();

        if (! $license) {
            Log::info('License validation: licença não encontrada', [
                'license_key' => $request->input('license_key'),
                'ip' => $request->ip(),
            ]);
            return response()->json([
                's' => 'i',
                'm' => 'Licença não encontrada',
            ]);
        }

        if (! $license->is_active) {
            Log::info('License validation: licença revogada', [
                'license_id' => $license->id,
                'license_key' => $license->license_key,
                'ip' => $request->ip(),
            ]);
            return response()->json([
                's' => 'r',
                'm' => 'Licença revogada',
            ]);
        }

        if ($license->is_expired) {
            Log::info('License validation: licença expirada', [
                'license_id' => $license->id,
                'license_key' => $license->license_key,
            ]);
            return response()->json([
                's' => 'e',
                'm' => 'Licença expirada',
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

            Log::warning('License validation: produto incorreto', [
                'license_id' => $license->id,
                'expected_product' => $license->product_id,
                'received_product' => $request->input('product_id'),
                'ip' => $request->ip(),
            ]);

            return response()->json([
                's' => 'i',
                'm' => 'Produto não corresponde a esta licença',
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

            Log::warning('License validation: conta não autorizada', [
                'license_id' => $license->id,
                'account' => $requestedAccount,
                'authorized' => $authorizedAccounts,
                'ip' => $request->ip(),
            ]);

            return response()->json([
                's' => 'i',
                'm' => 'Conta MT5 não autorizada para esta licença',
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

                Log::warning('License validation: broker não autorizado', [
                    'license_id' => $license->id,
                    'broker' => $requestedBroker,
                    'authorized' => $authorizedBrokers,
                    'ip' => $request->ip(),
                ]);

                return response()->json([
                    's' => 'i',
                    'm' => 'Broker/servidor não autorizado para esta licença',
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

        Log::info('License validation: sucesso', [
            'license_id' => $license->id,
            'account' => $requestedAccount,
            'ip' => $request->ip(),
        ]);

        return response()->json([
            's' => 'v',
            'e' => $license->expires_at?->toIso8601String(),
            'p' => $license->product->localized_name ?? $license->product->name,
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
                's' => 'x',
                'm' => 'Parâmetros inválidos',
            ], 422);
        }

        // Check blacklist
        $banned = Blacklist::check([
            'account_number' => $request->input('account_number'),
        ]);

        if ($banned) {
            return response()->json([
                's' => 'b',
                'm' => 'Conta banida permanentemente do sistema',
            ]);
        }

        $license = License::where('license_key', $request->input('license_key'))
            ->first();

        if (! $license) {
            return response()->json([
                's' => 'i',
                'm' => 'Licença não encontrada',
            ]);
        }

        if (! $license->is_active) {
            return response()->json([
                's' => 'r',
                'm' => 'Licença revogada',
            ]);
        }

        $authorizedAccounts = $license->account_numbers ?? [];
        $requestedAccount = $request->input('account_number');

        // Already activated on a different account?
        if (! empty($authorizedAccounts) && ! in_array($requestedAccount, $authorizedAccounts, true)) {
            return response()->json([
                's' => 'a',
                'm' => 'Licença já ativada noutra(s) conta(s)',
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
            's' => 'v',
            'm' => 'Licença ativada com sucesso',
        ]);
    }

    /**
     * Revoke a license (admin only).
     */
    public function revoke(Request $request, string $licenseKey): JsonResponse
    {
        $license = License::where('license_key', $licenseKey)->first();

        if (! $license) {
            return response()->json(['s' => 'i', 'm' => 'Not found'], 404);
        }

        $license->update([
            'is_active' => false,
        ]);

        return response()->json([
            's' => 'v',
            'm' => 'Licença revogada com sucesso',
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
            return response()->json(['s' => 'i', 'm' => 'Not found'], 404);
        }

        return response()->json([
            'k' => $license->license_key,
            'a' => $license->is_active,
            'e' => $license->is_expired,
            'n' => $license->account_numbers,
            'p' => $license->product->localized_name ?? $license->product->name,
        ]);
    }
}
