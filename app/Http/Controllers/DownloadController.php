<?php

namespace App\Http\Controllers;

use App\Models\License;
use App\Models\Product;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function __invoke(Request $request, string $locale, int $productId, string $filename)
    {
        $user = $request->user();

        $hasOrder = $user->orders()
            ->where('product_id', $productId)
            ->where('status', 'paid')
            ->exists();

        if (! $hasOrder) {
            abort(403);
        }

        $product = Product::findOrFail($productId);

        // Find license for this user + product
        $license = License::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->where('is_active', true)
            ->whereNotNull('account_numbers')
            ->first();

        if (! $license) {
            return redirect()->route('dashboard', ['locale' => $locale])
                ->with('warning', __('Precisas de gerar uma licença e associar uma conta MT5.'));
        }

        if (! $license->is_built) {
            return redirect()->route('dashboard', ['locale' => $locale])
                ->with('warning', __('O teu EA está em preparação. Aguarda confirmação por email.'));
        }

        // Serve from compiled/{license_key}/ folder
        $path = storage_path("app/compiled/{$license->license_key}/{$filename}");

        if (! file_exists($path)) {
            // Fallback to generic product folder
            $path = storage_path("app/products/{$product->slug}/{$filename}");
        }

        if (! file_exists($path)) {
            abort(404);
        }

        $content = file_get_contents($path);

        $contentType = match(true) {
            str_ends_with($filename, '.ex5') => 'application/octet-stream',
            str_ends_with($filename, '.zip') => 'application/zip',
            default => 'application/octet-stream',
        };

        return response($content, 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
