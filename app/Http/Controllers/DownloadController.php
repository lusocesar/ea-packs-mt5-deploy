<?php

namespace App\Http\Controllers;

use App\Models\License;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DownloadController extends Controller
{
    /** @var array<string> Allowed file extensions */
    private const ALLOWED_EXTENSIONS = ['ex5', 'zip', 'set', 'txt'];

    public function __invoke(Request $request, string $locale, int $productId, string $filename)
    {
        $user = $request->user();

        $hasOrder = $user->orders()
            ->where('product_id', $productId)
            ->where('status', 'paid')
            ->exists();

        if (! $hasOrder) {
            Log::warning('Download: tentativa sem compra', [
                'user_id' => $user->id,
                'product_id' => $productId,
                'filename' => $filename,
                'ip' => $request->ip(),
            ]);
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
            Log::warning('Download: tentativa sem licença', [
                'user_id' => $user->id,
                'product_id' => $productId,
            ]);
            return redirect()->route('dashboard', ['locale' => $locale])
                ->with('warning', __('Precisas de gerar uma licença e associar uma conta MT5.'));
        }

        if (! $license->is_built) {
            return redirect()->route('dashboard', ['locale' => $locale])
                ->with('warning', __('O teu EA está em preparação. Aguarda confirmação por email.'));
        }

        // Sanitize filename — prevent path traversal
        $safeFilename = basename($filename);
        $extension = strtolower(pathinfo($safeFilename, PATHINFO_EXTENSION));

        if (! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            abort(403, 'Tipo de ficheiro não permitido.');
        }

        // Serve from compiled/{license_key}/ folder
        $path = storage_path("app/compiled/{$license->license_key}/{$safeFilename}");

        if (! file_exists($path)) {
            // Fallback to generic product folder
            $path = storage_path("app/products/{$product->slug}/{$safeFilename}");
        }

        if (! file_exists($path)) {
            Log::error('Download: ficheiro não encontrado', [
                'user_id' => $user->id,
                'license_id' => $license->id,
                'path' => $path,
            ]);
            abort(404);
        }

        // Stream response instead of loading entire file into memory
        $contentType = match ($extension) {
            'zip' => 'application/zip',
            'txt', 'set' => 'text/plain',
            default => 'application/octet-stream',
        };

        // Increment download counter
        $license->increment('downloads_count');

        Log::info('Download: sucesso', [
            'user_id' => $user->id,
            'license_id' => $license->id,
            'filename' => $safeFilename,
        ]);

        return response()->download($path, $safeFilename, [
            'Content-Type' => $contentType,
        ]);
    }
}
