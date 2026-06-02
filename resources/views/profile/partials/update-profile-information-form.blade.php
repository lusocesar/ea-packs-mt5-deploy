<div class="card-void corner-cut p-8">
    <div class="mb-6">
        <h2 class="text-xl font-serif font-bold text-bone">{{ __('Informação do Perfil') }}</h2>
        <p class="text-ash text-sm mt-1">{{ __('Atualiza o teu nome e email.') }}</p>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update', ['locale' => app()->getLocale()]) }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Nome') }}</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('name')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('email')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 p-4 bg-amber/5 border border-amber/20 rounded">
                    <p class="text-ash text-sm">{{ __('O teu email não está verificado.') }}</p>
                    <button form="send-verification" class="mt-2 text-sm text-amber hover:text-amber-light transition underline">
                        {{ __('Clica aqui para reenviar o email de verificação.') }}
                    </button>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-amber text-sm">{{ __('Um novo link foi enviado.') }}</p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Billing Section -->
        <div class="mt-8 pt-6 border-t border-amber/10">
            <h3 class="text-sm font-mono text-amber uppercase tracking-wider mb-4">{{ __('Dados de Faturação') }}</h3>
            <div class="space-y-5">
                <div>
                    <label for="billing_name" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Nome de Faturação') }}</label>
                    <input id="billing_name" name="billing_name" type="text" value="{{ old('billing_name', $user->billing_name) }}" autocomplete="name"
                        class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
                    @error('billing_name')
                        <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="billing_address_line1" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Morada (Linha 1)') }}</label>
                    <input id="billing_address_line1" name="billing_address_line1" type="text" value="{{ old('billing_address_line1', $user->billing_address_line1) }}" autocomplete="address-line1"
                        class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
                    @error('billing_address_line1')
                        <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="billing_address_line2" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Morada (Linha 2)') }}</label>
                    <input id="billing_address_line2" name="billing_address_line2" type="text" value="{{ old('billing_address_line2', $user->billing_address_line2) }}" autocomplete="address-line2"
                        class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
                    @error('billing_address_line2')
                        <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="billing_city" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Cidade') }}</label>
                        <input id="billing_city" name="billing_city" type="text" value="{{ old('billing_city', $user->billing_city) }}" autocomplete="address-level2"
                            class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
                        @error('billing_city')
                            <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="billing_postal_code" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Código Postal') }}</label>
                        <input id="billing_postal_code" name="billing_postal_code" type="text" value="{{ old('billing_postal_code', $user->billing_postal_code) }}" autocomplete="postal-code"
                            class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
                        @error('billing_postal_code')
                            <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="billing_country" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('País') }}</label>
                        <select id="billing_country" name="billing_country" autocomplete="country"
                            class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
                            <option value="">{{ __('Selecionar...') }}</option>
                            @foreach(\App\Helpers\CountryHelper::getCountries(app()->getLocale()) as $code => $name)
                                <option value="{{ $code }}" {{ old('billing_country', $user->billing_country) === $code ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('billing_country')
                            <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="billing_vat_id" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('NIF / VAT ID') }}</label>
                        <input id="billing_vat_id" name="billing_vat_id" type="text" value="{{ old('billing_vat_id', $user->billing_vat_id) }}" autocomplete="off"
                            class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
                        @error('billing_vat_id')
                            <p class="mt-2 text-blood text-xs">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="btn-amber px-6 py-3 text-sm corner-cut">
                {{ __('Guardar') }}
            </button>
            @if (session('status') === 'profile-updated')
                <span class="text-amber text-sm font-mono">{{ __('Guardado.') }}</span>
            @endif
        </div>
    </form>
</div>
