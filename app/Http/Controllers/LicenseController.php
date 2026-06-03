<?php

namespace App\Http\Controllers;

use App\Jobs\BuildLicenseJob;
use App\Models\License;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LicenseController extends Controller
{
    /**
     * Generate a license for a paid order.
     */
    public function generate(Request $request, string $locale, int $orderId)
    {
        $user = $request->user();

        $order = Order::where('id', $orderId)
            ->where('user_id', $user->id)
            ->where('status', 'paid')
            ->with('product')
            ->firstOrFail();

        // Check if license already exists
        $existing = License::where('order_id', $orderId)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return redirect()->route('dashboard', ['locale' => $locale])
                ->with('warning', __('Já existe uma licença para esta compra.'));
        }

        $license = License::create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'product_id' => $order->product_id,
            'license_key' => 'EAP-' . strtoupper(Str::random(16)),
            'expires_at' => null, // Lifetime license by default
        ]);

        return redirect()->route('dashboard', ['locale' => $locale])
            ->with('success', __('Licença gerada com sucesso. Introduz o número da tua conta MT5.'));
    }

    /**
     * Update the MT5 account number for a license.
     */
    public function updateAccount(Request $request, string $locale, int $licenseId)
    {
        $request->validate([
            'account_number' => ['required', 'string', 'regex:/^\d+$/', 'max:20'],
            'broker_server' => ['nullable', 'string', 'max:100'],
        ], [
            'account_number.required' => __('O número da conta MT5 é obrigatório.'),
            'account_number.regex' => __('O número da conta MT5 deve conter apenas dígitos.'),
        ]);

        $user = $request->user();

        $license = License::where('id', $licenseId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $accountNumbers = $license->account_numbers ?? [];
        $newAccount = $request->input('account_number');
        if (! in_array($newAccount, $accountNumbers, true)) {
            $accountNumbers[] = $newAccount;
        }

        $brokerServers = $license->broker_servers ?? [];
        $newBroker = $request->input('broker_server');
        if (! empty($newBroker) && ! in_array($newBroker, $brokerServers, true)) {
            $brokerServers[] = $newBroker;
        }

        $license->update([
            'account_numbers' => $accountNumbers,
            'broker_servers' => $brokerServers,
            'activated_at' => now(),
            'is_built' => false, // Force rebuild when account changes
        ]);

        // Queue the build job
        BuildLicenseJob::dispatch($license->id);

        return redirect()->route('dashboard', ['locale' => $locale])
            ->with('success', __('Conta MT5 associada. O teu EA está a ser preparado — receberás notificação quando estiver pronto.'));
    }

    /**
     * Show license details (for admin or user).
     */
    public function show(Request $request, string $locale, int $licenseId)
    {
        $user = $request->user();

        $license = License::where('id', $licenseId)
            ->where('user_id', $user->id)
            ->with(['product', 'order'])
            ->firstOrFail();

        return view('license.show', compact('license'));
    }
}
