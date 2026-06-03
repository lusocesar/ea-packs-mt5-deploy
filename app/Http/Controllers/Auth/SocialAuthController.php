<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    private const ALLOWED_PROVIDERS = ['google', 'facebook', 'apple', 'auth0'];

    /**
     * Supported provider labels for UI messages.
     */
    private const PROVIDER_LABELS = [
        'google' => 'Google',
        'facebook' => 'Facebook',
        'apple' => 'Apple',
        'auth0' => 'Auth0',
    ];

    /**
     * Config keys required for each provider.
     */
    private const PROVIDER_CONFIG_KEYS = [
        'google' => ['client_id', 'client_secret'],
        'facebook' => ['client_id', 'client_secret'],
        'apple' => ['client_id', 'client_secret'],
        'auth0' => ['client_id', 'client_secret', 'base_url'],
    ];

    /**
     * Auth0 connection mapping for social providers.
     */
    private const AUTH0_CONNECTIONS = [
        'google' => 'google-oauth2',
        'facebook' => 'facebook',
        'apple' => 'apple',
    ];

    /**
     * Redirect the user to the provider's OAuth page.
     */
    public function redirect(string $provider): RedirectResponse
    {
        Log::info("Social redirect: " . $provider . " configured=" . var_export($this->isProviderConfigured($provider), true) . " auth0=" . var_export($this->isProviderConfigured("auth0"), true));

        if (! $this->isAllowedProvider($provider)) {
            abort(404);
        }

        // Check if provider is configured
        if (! $this->isProviderConfigured($provider)) {
            // Fallback: try Auth0 as proxy for Google/Facebook/Apple
            if (
                $provider !== 'auth0'
                && $this->isProviderConfigured('auth0')
                && isset(self::AUTH0_CONNECTIONS[$provider])
            ) {
                session(['auth0_real_provider' => $provider]);
                $driver = Socialite::driver('auth0')
                    ->with(['connection' => self::AUTH0_CONNECTIONS[$provider]]);
                return $driver->redirect();
            }

            return redirect()
                ->route('login')
                ->with('status', __('O login com :provider não está configurado. Contacta o suporte.', ['provider' => self::PROVIDER_LABELS[$provider] ?? $provider]));
        }

        // Store affiliate code in session so it survives the OAuth round-trip
        if (request()->hasCookie('affiliate_code')) {
            session(['pending_affiliate_code' => request()->cookie('affiliate_code')]);
        }

        // Apple requires "name" scope on first auth to receive the user's name
        $scopes = [];
        if ($provider === 'apple') {
            $scopes = ['name', 'email'];
        }

        $driver = Socialite::driver($provider);

        if (! empty($scopes)) {
            $driver->scopes($scopes);
        }

        return $driver->redirect();
    }

    /**
     * Handle the provider callback.
     */
    public function callback(string $provider): RedirectResponse
    {
        if (! $this->isAllowedProvider($provider)) {
            abort(404);
        }

        // Handle Auth0 proxy callback
        $realProvider = $provider;
        if ($provider === 'auth0' && session()->has('auth0_real_provider')) {
            $realProvider = session('auth0_real_provider');
        }

        if (! $this->isProviderConfigured($provider)) {
            session()->forget('auth0_real_provider');
            return redirect()
                ->route('login')
                ->with('status', __('O login com :provider não está configurado.', ['provider' => self::PROVIDER_LABELS[$realProvider] ?? $provider]));
        }

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            Log::warning('Social auth: falha no callback', [
                'provider' => $provider,
                'error' => $e->getMessage(),
                'ip' => request()->ip(),
            ]);
            session()->forget('auth0_real_provider');
            return redirect()
                ->route('login')
                ->with('status', __('Falha na autenticação com :provider. Tenta novamente.', ['provider' => self::PROVIDER_LABELS[$realProvider] ?? $provider]));
        }

        $email = $socialUser->getEmail();

        if (empty($email)) {
            session()->forget('auth0_real_provider');
            return redirect()
                ->route('login')
                ->with('status', __('Não foi possível obter o email da conta :provider.', ['provider' => self::PROVIDER_LABELS[$realProvider] ?? $provider]));
        }

        // 1. Try to find user by provider + provider_id
        $user = User::where('provider', $realProvider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        // 2. If not found, try by email and link provider
        if (! $user) {
            $user = User::where('email', $email)->first();

            if ($user) {
                // Link social provider to existing account
                $user->update([
                    'provider' => $realProvider,
                    'provider_id' => $socialUser->getId(),
                    'avatar' => $socialUser->getAvatar(),
                    'email_verified_at' => now(),
                ]);
            }
        }

        // 3. Create new user if not found
        if (! $user) {
            $name = $this->resolveName($socialUser, $realProvider);

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
                'provider' => $realProvider,
                'provider_id' => $socialUser->getId(),
                'avatar' => $socialUser->getAvatar(),
                'email_verified_at' => now(),
                // terms_accepted_at stays null — middleware will force acceptance
            ]);

            Log::info('Social auth: novo user criado', [
                'user_id' => $user->id,
                'provider' => $realProvider,
                'email' => $email,
            ]);
        }

        // Update avatar if changed
        if ($user->avatar !== $socialUser->getAvatar() && $socialUser->getAvatar()) {
            $user->update(['avatar' => $socialUser->getAvatar()]);
        }

        Auth::login($user, false);

        // Clear any pending affiliate code from session
        session()->forget('pending_affiliate_code');
        session()->forget('auth0_real_provider');

        return redirect()->intended(route('dashboard', ['locale' => app()->getLocale()]));
    }

    /**
     * Check if the provider is allowed.
     */
    private function isAllowedProvider(string $provider): bool
    {
        return in_array($provider, self::ALLOWED_PROVIDERS, true);
    }

    /**
     * Check if the provider has valid credentials configured.
     */
    private function isProviderConfigured(string $provider): bool
    {
        $config = config("services.{$provider}");

        if (! is_array($config)) {
            return false;
        }

        foreach (self::PROVIDER_CONFIG_KEYS[$provider] ?? [] as $key) {
            if (empty($config[$key])) {
                return false;
            }
        }

        return true;
    }

    /**
     * Resolve the user's name from the social user object.
     * Apple only sends name on the FIRST authentication.
     */
    private function resolveName(\Laravel\Socialite\Contracts\User $socialUser, string $provider): string
    {
        $name = $socialUser->getName();

        if (! empty($name)) {
            return $name;
        }

        // Apple: try to get name from the user object (only on first login)
        if ($provider === 'apple') {
            $user = $socialUser->user;
            if (! empty($user['name'])) {
                $firstName = $user['name']['firstName'] ?? '';
                $lastName = $user['name']['lastName'] ?? '';
                $fullName = trim("{$firstName} {$lastName}");
                if (! empty($fullName)) {
                    return $fullName;
                }
            }
        }

        // Fallback: use email prefix
        $email = $socialUser->getEmail();
        if ($email) {
            return ucfirst(explode('@', $email)[0]);
        }

        return 'User';
    }
}
