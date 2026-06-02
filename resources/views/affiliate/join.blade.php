<x-app-layout>
    <section class="py-20 relative">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Programa de Afiliados') }}</span>
            <h1 class="text-4xl lg:text-5xl font-serif font-bold text-bone mb-6">{{ __('Junta-te ao Exército') }}</h1>
            <p class="text-ash-light text-lg leading-relaxed mb-8">
                {{ __('Ganha 20% de comissão em cada venda que fizeres. Partilha o teu link, ajuda outros traders a equiparem-se, e recebe.') }}
            </p>

            <div class="grid grid-cols-3 gap-4 mb-10">
                <div class="card-void p-6 corner-cut">
                    <div class="stat-number text-3xl text-amber">20%</div>
                    <p class="text-ash text-xs mt-2">{{ __('Comissão') }}</p>
                </div>
                <div class="card-void p-6 corner-cut">
                    <div class="stat-number text-3xl text-amber">60</div>
                    <p class="text-ash text-xs mt-2">{{ __('Dias Cookie') }}</p>
                </div>
                <div class="card-void p-6 corner-cut">
                    <div class="stat-number text-3xl text-amber">€</div>
                    <p class="text-ash text-xs mt-2">{{ __('Pagamento') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('affiliate.join', ['locale' => app()->getLocale()]) }}">
                @csrf
                <button type="submit" class="btn-amber px-10 py-4 text-sm corner-cut">
                    {{ __('Tornar-me Afiliado') }}
                </button>
            </form>

            <p class="text-ash-dark text-xs mt-6">
                {{ __('Ao juntares-te, aceitas os termos do programa de afiliados.') }}
            </p>
        </div>
    </section>
</x-app-layout>
