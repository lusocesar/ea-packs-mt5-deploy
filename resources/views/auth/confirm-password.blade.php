<x-guest-layout>
    <div class="mb-4 text-sm text-ash">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Password') }}</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('password')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end mt-4">
            <button type="submit" class="btn-amber px-6 py-3 text-sm corner-cut">
                {{ __('Confirm') }}
            </button>
        </div>
    </form>
</x-guest-layout>
