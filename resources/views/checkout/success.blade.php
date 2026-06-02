<x-app-layout>
    <section class="py-20 relative min-h-[60vh] flex items-center">
        <div class="max-w-2xl mx-auto px-4 text-center">
            <!-- Success Icon -->
            <div class="w-20 h-20 rounded-full bg-amber/10 border border-amber/20 flex items-center justify-center mx-auto mb-8">
                <svg class="w-10 h-10 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <span class="font-mono text-xs text-amber uppercase tracking-[0.3em]">{{ __('Missão Concluída') }}</span>
            <h1 class="text-4xl lg:text-5xl font-serif font-bold text-bone mt-4 mb-6">
                {{ __('Pagamento Confirmado') }}
            </h1>
            <p class="text-ash-light text-lg leading-relaxed mb-8">
                {{ __('O teu arsenal está pronto. Receberás um email com os detalhes do download e acesso imediato à área de membros.') }}
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('dashboard', ['locale' => $locale]) }}" class="btn-amber px-8 py-4 inline-block corner-cut">
                    {{ __('Central de Comando') }}
                </a>
                <a href="{{ route('home', ['locale' => $locale]) }}" class="btn-outline px-8 py-4 inline-block corner-cut">
                    {{ __('Voltar ao Quartel') }}
                </a>
            </div>
        </div>
    </section>
</x-app-layout>
