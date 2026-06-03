<?php

use App\Http\Controllers\Admin\AdminAffiliateController;
use App\Http\Controllers\Admin\AdminBlacklistController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLicenseController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\AffiliateController;
use App\Http\Controllers\Api\LicenseController as ApiLicenseController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\DropController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\LicenseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Supported locales
$locales = ['pt', 'pt-BR', 'en', 'es', 'ar', 'ru', 'zh', 'zh-HK', 'ja', 'tr'];

// Routes with locale prefix
Route::prefix('{locale}')
    ->whereIn('locale', $locales)
    ->group(function () {

        Route::get('/', function () {
            return view('landing');
        })->name('home');

        Route::get('/produtos', function () {
            return view('products');
        })->name('products');

// FIX: Passa o modelo Product para a view, evitando "Undefined variable $product"
        // nas directives @section que precisam do nome do produto antes do bloco @php.
        Route::get('/produtos/{pack}', function ($locale, $pack) {
            $product = App\Models\Product::where('slug', $pack)->firstOrFail();
            return view('product', ['pack' => $pack, 'product' => $product]);
        })->name('product');

        Route::get('/faq', function () {
            return view('faq');
        })->name('faq');

        Route::get('/tutoriais', function () {
            return view('tutoriais');
        })->name('tutoriais');

        // Legal pages
        Route::get('/termos', function () {
            return view('legal.terms');
        })->name('terms');

        Route::get('/privacidade', function () {
            return view('legal.privacy');
        })->name('privacy');

        Route::get('/appeal', function () {
            return view('legal.appeal');
        })->name('appeal');

        Route::get('/reembolso', function () {
            return view('legal.refund');
        })->name('refund');

        Route::get('/cookies', function () {
            return view('legal.cookies');
        })->name('cookies');

        // Stripe Checkout — specific routes FIRST, before the generic {slug} route
        Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
        Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');
        Route::post('/checkout/{slug}', [CheckoutController::class, 'process'])->name('checkout.process');
        Route::get('/checkout/{slug}', [CheckoutController::class, 'checkout'])->name('checkout');

        Route::middleware(['auth', 'terms'])->group(function () {
            Route::get('/dashboard', DashboardController::class)->middleware(['verified'])->name('dashboard');
            Route::get('/biblioteca', LibraryController::class)->name('library');
            Route::get('/drops', DropController::class)->name('drops');
            Route::get('/download/{product}/{filename}', [DownloadController::class, '__invoke'])
                ->name('download.file')
                ->whereNumber('product');
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
            Route::get('/profile/export', [ProfileController::class, 'export'])
                ->middleware('throttle:5,1')
                ->name('profile.export');

            // License routes
            Route::post('/licenca/gerar/{order}', [LicenseController::class, 'generate'])->name('license.generate');
            Route::patch('/licenca/{license}/conta', [LicenseController::class, 'updateAccount'])->name('license.update-account');
            Route::get('/licenca/{license}', [LicenseController::class, 'show'])->name('license.show');

            // Affiliate routes
            Route::get('/afiliado', [AffiliateController::class, 'index'])->name('affiliate.dashboard');
            Route::post('/afiliado/juntar', [AffiliateController::class, 'join'])->name('affiliate.join');

            // Terms acceptance (required for social login users)
            Route::get('/termos/aceitar', function () {
                return view('auth.terms-accept');
            })->name('terms.accept');
            Route::post('/termos/aceitar', function (\Illuminate\Http\Request $request) {
                $request->validate(['terms_accepted' => 'required|accepted']);
                $request->user()->update(['terms_accepted_at' => now()]);
                return redirect()->route('home', ['locale' => app()->getLocale()]);
            })->name('terms.accept.store');
        });
    });

// Stripe webhook (outside locale prefix)
Route::post('/stripe/webhook', [CheckoutController::class, 'webhook'])->name('stripe.webhook');

// Health check (outside locale prefix)
Route::get('/health', \App\Http\Controllers\HealthController::class)->name('health');

// Sitemap
Route::get('/sitemap.xml', \App\Http\Controllers\SitemapController::class)->name('sitemap');

// Redirect root to detected locale
Route::get('/', function (\Illuminate\Http\Request $request) {
    $supported = ['pt', 'pt-BR', 'en', 'es', 'ar', 'ru', 'zh', 'zh-HK', 'ja', 'tr'];

    // 1. Check cookie preference
    $cookie = $request->cookie('locale');
    if ($cookie && in_array($cookie, $supported)) {
        return redirect('/' . $cookie);
    }

    // 2. Detect from Accept-Language header
    $acceptLang = $request->getPreferredLanguage($supported);
    if ($acceptLang && in_array($acceptLang, $supported)) {
        return redirect('/' . $acceptLang)->withCookie(cookie('locale', $acceptLang, 60 * 24 * 365));
    }

    // 3. Default to Portuguese
    return redirect('/pt');
});

// Admin routes (no locale prefix)
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::resource("drops", App\Http\Controllers\Admin\AdminDropController::class)->except(["show"]);

        Route::get('licenses', [AdminLicenseController::class, 'index'])->name('licenses.index');
        Route::get('licenses/{license}', [AdminLicenseController::class, 'show'])->name('licenses.show');
        Route::post('licenses/{license}/revoke', [AdminLicenseController::class, 'revoke'])->name('licenses.revoke');
        Route::post('licenses/{license}/reactivate', [AdminLicenseController::class, 'reactivate'])->name('licenses.reactivate');

        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');

        Route::get('affiliates', [AdminAffiliateController::class, 'index'])->name('affiliates.index');

        Route::get('blacklist', [AdminBlacklistController::class, 'index'])->name('blacklist.index');
        Route::post('blacklist', [AdminBlacklistController::class, 'store'])->name('blacklist.store');
        Route::delete('blacklist/{blacklist}', [AdminBlacklistController::class, 'destroy'])->name('blacklist.destroy');
    });

require __DIR__.'/auth.php';
