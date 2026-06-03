<div class="card-void corner-cut p-8">
    <div class="mb-6">
        <h2 class="text-xl font-serif font-bold text-bone">{{ __('Segurança') }}</h2>
        <p class="text-ash text-sm mt-1">{{ __('Altera a tua password para manter a conta segura.') }}</p>
    </div>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Password Atual') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" required autocomplete="current-password"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('current_password', 'updatePassword')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Nova Password') }}</label>
            <input id="update_password_password" name="password" type="password" required autocomplete="new-password"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('password', 'updatePassword')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Confirmar Password') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-amber px-6 py-3 text-sm corner-cut">
                {{ __('Guardar') }}
            </button>
            @if (session('status') === 'password-updated')
                <span class="text-amber text-sm font-mono">{{ __('Guardado.') }}</span>
            @endif
        </div>
    </form>
</div>
