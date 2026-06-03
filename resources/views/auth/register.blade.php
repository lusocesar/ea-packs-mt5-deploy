<x-guest-layout>
    <div class="text-center mb-8">
        <span class="font-mono text-xs text-amber uppercase tracking-[0.3em]">{{ __('Novo Recruta') }}</span>
        <h1 class="text-3xl font-serif font-bold text-bone mt-2">{{ __('Criar Conta') }}</h1>
        <p class="text-ash text-sm mt-2">{{ __('Junta-te ao exército de traders equipados.') }}</p>
    </div>

    {{-- Social Login --}}
    <x-social-buttons />

    {{-- Divider --}}
    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-amber/10"></div>
        </div>
        <div class="relative flex justify-center text-xs">
            <span class="px-3 bg-void text-ash-dark font-mono uppercase tracking-wider">{{ __('Ou preencher manualmente') }}</span>
        </div>
    </div>

    <form method="POST" action="{{ route('register') }}" class="card-void corner-cut p-8">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-xs font-mono text-ash uppercase tracking-wide mb-2">{{ __('Nome') }}</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('name')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="mt-5">
            <label for="email" class="block text-xs font-mono text-ash uppercase tracking-wide mb-2">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('email')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mt-5">
            <label for="password" class="block text-xs font-mono text-ash uppercase tracking-wide mb-2">{{ __('Password') }}</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('password')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mt-5">
            <label for="password_confirmation" class="block text-xs font-mono text-ash uppercase tracking-wide mb-2">{{ __('Confirmar Password') }}</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('password_confirmation')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Terms Checkbox -->
        <div class="mt-6">
            <label class="flex items-start gap-3 cursor-pointer p-2 -m-2 rounded">
                <input type="checkbox" name="terms_accepted" value="1" required
                    class="mt-1 w-5 h-5 border border-amber/30 rounded bg-void-light text-amber focus:ring-amber focus:ring-1">
                <span class="text-ash text-xs leading-relaxed">
                    {{ __('Li e aceito os') }} <a href="{{ route('terms', ['locale' => app()->getLocale()]) }}" target="_blank" class="text-amber hover:underline">{{ __('Termos de Serviço') }}</a> {{ __('e a') }} <a href="{{ route('privacy', ['locale' => app()->getLocale()]) }}" target="_blank" class="text-amber hover:underline">{{ __('Política de Privacidade') }}</a>. {{ __('Confirmo que tenho pelo menos 18 anos.') }}
                </span>
            </label>
            @error('terms_accepted')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('login') }}" class="text-xs text-ash-light hover:text-amber transition">
                {{ __('Já tens conta? Entrar') }}
            </a>
            <button type="submit" class="btn-amber px-6 py-3 text-sm corner-cut">
                {{ __('Registar') }}
            </button>
        </div>

        <p class="text-ash-dark text-xs mt-4 text-center">{{ __('Os dados de faturação serão pedidos no checkout.') }}</p>
    </form>
</x-guest-layout>
