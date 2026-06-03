<x-guest-layout>
    <div class="max-w-lg mx-auto">
        <div class="text-center mb-8">
            <span class="font-mono text-xs text-amber uppercase tracking-[0.3em]">{{ __('Bem-vindo') }}</span>
            <h1 class="text-2xl font-serif font-bold text-bone mt-2">{{ __('Aceitar Termos') }}</h1>
            <p class="text-ash text-sm mt-2">{{ __('Para continuar, precisas de aceitar os nossos termos e condições.') }}</p>
        </div>

        <form method="POST" action="{{ route('terms.accept.store', ['locale' => app()->getLocale()]) }}" class="card-void corner-cut p-8">
            @csrf

            <div class="bg-void-light border border-amber/10 rounded p-4 mb-6 max-h-64 overflow-y-auto text-sm text-ash leading-relaxed">
                {!! nl2br(e(__('Ao utilizar este serviço, concordas com os nossos Termos de Serviço e Política de Privacidade. Os nossos produtos são ferramentas de software para a plataforma MetaTrader 5. O desempenho passado não garante resultados futuros. O trading envolve risco significativo de perda. Não somos responsáveis por perdas financeiras resultantes da utilização dos nossos produtos. As licenças são pessoais e intransferíveis. A partilha de licenças resultará em banimento permanente.'))) !!}
            </div>

            <div class="flex items-start gap-3 mb-6">
                <input type="checkbox" name="terms_accepted" id="terms_accepted" value="1" required
                    class="mt-1 rounded border-amber/20 bg-void text-amber focus:ring-amber/30">
                <label for="terms_accepted" class="text-sm text-ash">
                    {{ __('Li e aceito os') }} <a href="{{ route('terms', ['locale' => app()->getLocale()]) }}" class="text-amber hover:underline" target="_blank">{{ __('Termos de Serviço') }}</a> {{ __('e a') }} <a href="{{ route('privacy', ['locale' => app()->getLocale()]) }}" class="text-amber hover:underline" target="_blank">{{ __('Política de Privacidade') }}</a>.
                </label>
            </div>
            @error('terms_accepted')
                <p class="text-blood text-xs mb-4">{{ $message }}</p>
            @enderror

            <button type="submit" class="w-full bg-amber text-void py-3 rounded text-sm font-medium hover:bg-amber-light transition">
                {{ __('Continuar') }}
            </button>
        </form>
    </div>
</x-guest-layout>
