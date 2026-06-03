<x-guest-layout>
    <div class="text-center mb-8">
        <span class="font-mono text-xs text-amber uppercase tracking-[0.3em]">{{ __('Recuperação') }}</span>
        <h1 class="text-3xl font-serif font-bold text-bone mt-2">{{ __('Recuperar Password') }}</h1>
        <p class="text-ash text-sm mt-2">{{ __('Indica o teu email e enviamos um link de recuperação.') }}</p>
    </div>

    @if (session('status'))
        <div class="mb-6 p-4 bg-amber/10 border border-amber/20 text-amber text-sm rounded corner-cut">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="card-void corner-cut p-8">
        @csrf

        <div>
            <label for="email" class="block text-xs font-mono text-ash uppercase tracking-wider mb-2">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="w-full bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm placeholder-ash-dark focus:outline-none focus:border-amber focus:ring-1 focus:ring-amber/30 transition">
            @error('email')
                <p class="mt-2 text-blood text-xs">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('login') }}" class="text-xs text-ash-light hover:text-amber transition">
                ← {{ __('Voltar ao Login') }}
            </a>
            <button type="submit" class="btn-amber px-6 py-3 text-sm corner-cut">
                {{ __('Enviar Link') }}
            </button>
        </div>
    </form>
</x-guest-layout>
