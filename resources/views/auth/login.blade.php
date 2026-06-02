<x-guest-layout>
    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-6 p-4 bg-amber/10 border border-amber/20 text-amber text-sm rounded corner-cut">
            {{ session('status') }}
        </div>
    @endif

    <div class="text-center mb-8">
        <span class="font-mono text-xs text-amber uppercase tracking-[0.3em]">{{ __('Acesso Restrito') }}</span>
        <h1 class="text-3xl font-serif font-bold text-bone mt-2">{{ __('Entrar') }}</h1>
        <p class="text-ash text-sm mt-2">{{ __('Acesso à Central de Comando.') }}</p>
    </div>

    {{-- Social Login --}}
    <x-social-buttons />

    {{-- Divider --}}
    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-amber/10"></div>
        </div>
        <div class="relative flex justify-center text-xs">
            <span class="px-3 bg-void text-ash-dark font-mono uppercase tracking-wider">{{ __('Ou continuar com') }}</span>
        </div>
    </div>

    <form method="POST" action="{{ route('login') }}" class="card-void corner-cut p-8">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('email')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mt-5">
            <label for="password" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Password') }}</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('password')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="block mt-5">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-amber/20 bg-void-light text-amber focus:ring-amber/30">
                <span class="ms-2 text-sm text-ash-light">{{ __('Lembrar-me') }}</span>
            </label>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs text-ash-light hover:text-amber transition">
                    {{ __('Esqueceste a password?') }}
                </a>
            @endif
            <button type="submit" class="btn-amber px-6 py-3 text-sm corner-cut">
                {{ __('Entrar') }}
            </button>
        </div>
    </form>

    <p class="text-center mt-6 text-sm text-ash-light">
        {{ __('Ainda não tens conta?') }}
        <a href="{{ route('register') }}" class="text-amber hover:text-amber-light font-medium transition">{{ __('Registar') }}</a>
    </p>
</x-guest-layout>
