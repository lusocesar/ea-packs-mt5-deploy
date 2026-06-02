<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $checks = [
            'app' => true,
            'database' => $this->checkDatabase(),
            'storage' => $this->checkStorage(),
            'stripe' => $this->checkStripe(),
        ];

        $allOk = ! in_array(false, $checks, true);

        return response()->json([
            'status' => $allOk ? 'ok' : 'degraded',
            'checks' => $checks,
            'timestamp' => now()->toIso8601String(),
        ], $allOk ? 200 : 503);
    }

    private function checkDatabase(): bool
    {
        try {
            DB::select('SELECT 1');
            return true;
        } catch (\Exception) {
            return false;
        }
    }

    private function checkStorage(): bool
    {
        try {
            return is_writable(storage_path('app'));
        } catch (\Exception) {
            return false;
        }
    }

    private function checkStripe(): bool
    {
        $key = config('services.stripe.secret');
        return $key && ! str_contains($key, 'placeholder') && strlen($key) > 20;
    }
}
