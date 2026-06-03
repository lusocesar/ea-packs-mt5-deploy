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

    private const PROVIDER_LABELS = [
        'google' => 'Google',
        'facebook' => 'Facebook',
        'apple' => 'Apple',
        'auth0' => 'Auth0',
    ];

    private const PROVIDER_CONFIG_KEYS = [
        'google' => ['client_id', 'client_secret'],
        'facebook' => ['client_id', 'client_secret'],
        'apple' => ['client_id', 'client_secret'],
        'auth0' => ['client_id', 'client_secret', 'base_url'],
    ];

    private const AUTH0_CONNECTIONS = [
        'google' => 'google-oauth2',
        'facebook' => 'facebook',
        'apple' => 'apple',
    ];

    public function redirect(string $provider): RedirectResponse
    {
        Log::info('Social redirect called', ['provider' => $provider, 'configured' => $this->isProviderConfigured($provider), 'auth0_configured' => $this->isProviderConfigured('auth0')]);
        if (! $this->isAllowedProvider($provider)) {
            abort(404);
        }

        if (! $this->isProviderConfigured($provider)) {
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

        if (request()->hasCookie('affiliate_code')) {
            session(['pending_affiliate_code' => request()->cookie('affiliate_code')]);
        }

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

    public function callback(string $provider): RedirectResponse
    {
        if (! $this->isAllowedProvider($provider)) {
            abort(404);
        }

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

        $user = User::where('provider', $realProvider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if (! $user) {
            $user = User::where('email', $email)->first();

            if ($user) {
                $user->update([
                    'provider' => $realProvider,
                    'provider_id' => $socialUser->getId(),
                    'avatar' => $socialUser->getAvatar(),
                ]);
            }
        }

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
            ]);

            Log::info('Social auth: novo user criado', [
                'user_id' => $user->id,
                'provider' => $realProvider,
                'email' => $email,
            ]);
        }

        if ($user->avatar !== $socialUser->getAvatar() && $socialUser->getAvatar()) {
            $user->update(['avatar' => $socialUser->getAvatar()]);
        }

        Auth::login($user, false);

        session()->forget('pending_affiliate_code');
        session()->forget('auth0_real_provider');

        return redirect()->intended(route('dashboard', ['locale' => app()->getLocale()]));
    }

    private function isAllowedProvider(string $provider): bool
    {
        return in_array($provider, self::ALLOWED_PROVIDERS, true);
    }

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

    private function resolveName(\Laravel\Socialite\Contracts\User $socialUser, string $provider): string
    {
        $name = $socialUser->getName();

        if (! empty($name)) {
            return $name;
        }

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

        $email = $socialUser->getEmail();
        if ($email) {
            return ucfirst(explode('@', $email)[0]);
        }

        return 'User';
    }
}
