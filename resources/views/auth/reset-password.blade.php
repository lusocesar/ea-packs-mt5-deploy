<x-guest-layout>
    <div class="text-center mb-8">
        <span class="font-mono text-xs text-amber uppercase tracking-[0.3em]">{{ __('Nova Password') }}</span>
        <h1 class="text-3xl font-serif font-bold text-bone mt-2">{{ __('Redefinir Password') }}</h1>
        <p class="text-ash text-sm mt-2">{{ __('Cria uma nova password segura.') }}</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="card-void corner-cut p-8">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('email')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mt-5">
            <label for="password" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Nova Password') }}</label>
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

        <div class="flex justify-end mt-6">
            <button type="submit" class="btn-amber px-6 py-3 text-sm corner-cut">
                {{ __('Redefinir Password') }}
            </button>
        </div>
    </form>
</x-guest-layout>
