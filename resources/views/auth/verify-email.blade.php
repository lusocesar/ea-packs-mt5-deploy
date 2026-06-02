<x-guest-layout>
    <div class="text-center mb-8">
        <span class="font-mono text-xs text-amber uppercase tracking-[0.3em]">{{ __('Verificação') }}</span>
        <h1 class="text-3xl font-serif font-bold text-bone mt-2">{{ __('Verificar Email') }}</h1>
        <p class="text-ash text-sm mt-2">{{ __('Obrigado por te registares! Antes de começar, confirma o teu email.') }}</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 p-4 bg-amber/10 border border-amber/20 text-amber text-sm rounded corner-cut">
            {{ __('Um novo link de verificação foi enviado para o teu email.') }}
        </div>
    @endif

    <div class="card-void corner-cut p-8 text-center">
        <p class="text-ash-light text-sm mb-6">
            {{ __('Se não recebeste o email, clica abaixo para reenviar.') }}
        </p>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-amber px-6 py-3 text-sm corner-cut">
                {{ __('Reenviar Email de Verificação') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="text-xs text-ash-light hover:text-blood transition">
                {{ __('Sair') }}
            </button>
        </form>
    </div>
</x-guest-layout>
