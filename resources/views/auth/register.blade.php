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
            <label for="name" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Nome') }}</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('name')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="mt-5">
            <label for="email" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('email')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mt-5">
            <label for="password" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Password') }}</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('password')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mt-5">
            <label for="password_confirmation" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Confirmar Password') }}</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('password_confirmation')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Billing Information -->
        <div class="mt-8 pt-6 border-t border-amber/10">
            <h3 class="text-sm font-mono text-amber uppercase tracking-wider mb-4">{{ __('Dados de Faturação') }}</h3>

            <div>
                <label for="billing_name" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Nome Fiscal') }}</label>
                <input id="billing_name" type="text" name="billing_name" value="{{ old('billing_name') }}" autocomplete="name"
                    class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition"
                    placeholder="{{ __('Nome completo para a fatura') }}">
                @error('billing_name')
                    <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-4">
                <label for="billing_address_line1" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Morada') }}</label>
                <input id="billing_address_line1" type="text" name="billing_address_line1" value="{{ old('billing_address_line1') }}" autocomplete="address-line1"
                    class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition"
                    placeholder="{{ __('Linha 1') }}">
                @error('billing_address_line1')
                    <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-4">
                <input id="billing_address_line2" type="text" name="billing_address_line2" value="{{ old('billing_address_line2') }}" autocomplete="address-line2"
                    class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition"
                    placeholder="{{ __('Linha 2 (opcional)') }}">
                @error('billing_address_line2')
                    <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mt-4">
                <div>
                    <label for="billing_city" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Cidade') }}</label>
                    <input id="billing_city" type="text" name="billing_city" value="{{ old('billing_city') }}" autocomplete="address-level2"
                        class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
                    @error('billing_city')
                        <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="billing_postal_code" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Código Postal') }}</label>
                    <input id="billing_postal_code" type="text" name="billing_postal_code" value="{{ old('billing_postal_code') }}" autocomplete="postal-code"
                        class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
                    @error('billing_postal_code')
                        <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <label for="billing_country" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('País') }}</label>
                <select id="billing_country" name="billing_country" autocomplete="country"
                    class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
                    <option value="">{{ __('Selecionar país') }}</option>
                    @foreach(\App\Helpers\CountryHelper::getCountries() as $code => $label)
                        <option value="{{ $code }}" @selected(old('billing_country') === $code)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('billing_country')
                    <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-4">
                <label for="billing_vat_id" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('NIF / VAT / Tax ID') }}</label>
                <input id="billing_vat_id" type="text" name="billing_vat_id" value="{{ old('billing_vat_id') }}"
                    class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition"
                    placeholder="{{ __('Opcional — para empresas') }}">
                @error('billing_vat_id')
                    <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Terms Checkbox -->
        <div class="mt-6 pt-6 border-t border-amber/10">
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="terms_accepted" value="1" required
                    class="mt-0.5 w-4 h-4 border border-amber/30 rounded bg-void-light text-amber focus:ring-amber focus:ring-1">
                <span class="text-ash text-xs leading-relaxed">
                    {{ __('Li e aceito os') }} <a href="{{ route('terms', ['locale' => app()->getLocale()]) }}" target="_blank" class="text-amber hover:underline">{{ __('Termos de Serviço') }}</a> {{ __('e a') }} <a href="{{ route('privacy', ['locale' => app()->getLocale()]) }}" target="_blank" class="text-amber hover:underline">{{ __('Política de Privacidade') }}</a>. {{ __('Confirmo que tenho pelo menos 18 anos.') }}
                </span>
            </label>
            @error('terms_accepted')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Risk Disclaimer -->
        <div class="mt-4 border border-blood/30 bg-blood/5 p-3 rounded">
            <p class="text-blood text-xs leading-relaxed">
                <strong>{{ __('Aviso:') }}</strong> {{ __('O trading envolve risco significativo de perda. Os resultados passados não garantem resultados futuros. Só deves operar com capital que podes perder.') }}
            </p>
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
    </form>
</x-guest-layout>
