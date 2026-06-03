<x-app-layout>
    <!-- ═══════════════════════════════════════
         ACADEMIA DE COMBATE - Tutoriais
         ── Treino para o campo ──
    ═══════════════════════════════════════ -->
    <section class="py-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-16">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Campo de Treino') }}</span>
                <h1 class="text-5xl lg:text-6xl font-serif font-bold text-bone mb-4">
                    {{ __('Academia de') }} <span class="text-gradient">{{ __('Combate') }}</span>
                </h1>
                <p class="text-ash-light text-lg max-w-2xl leading-relaxed">
                    {{ __('Vídeos de treino para dominar o MetaTrader 5 e os bots de trading automatizado. Sem teoria. Só prática.') }}
                </p>
            </div>

            <!-- Video Grid -->
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Video 1 -->
                <div class="card-void corner-cut overflow-hidden group">
                    <div class="relative aspect-video bg-void-light">
                        <video class="w-full h-full object-cover" controls poster="" preload="metadata">
                            <source src="/videos/01-Abrir_MT5_Conta.mp4" type="video/mp4">
                        </video>
                        <div class="absolute top-3 left-3">
                            <span class="badge-amber px-2 py-1 rounded text-xs">01</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-serif font-bold text-bone mb-2">{{ __('Abrir Conta MT5') }}</h3>
                        <p class="text-ash text-sm leading-relaxed">{{ __('Passo a passo para criar e configurar uma conta no MetaTrader 5. O ponto de partida de qualquer trader.') }}</p>
                        <div class="mt-4 flex items-center gap-2 text-ash-dark text-xs font-mono">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ __("~3 min") }}</span>
                        </div>
                    </div>
                </div>

                <!-- Video 2 -->
                <div class="card-void corner-cut overflow-hidden group">
                    <div class="relative aspect-video bg-void-light">
                        <video class="w-full h-full object-cover" controls poster="" preload="metadata">
                            <source src="/videos/02-Add_indicators.mp4" type="video/mp4">
                        </video>
                        <div class="absolute top-3 left-3">
                            <span class="badge-amber px-2 py-1 rounded text-xs">02</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-serif font-bold text-bone mb-2">{{ __('Adicionar Indicadores') }}</h3>
                        <p class="text-ash text-sm leading-relaxed">{{ __('Como instalar e configurar indicadores no MetaTrader 5. Análise técnica ao teu alcance.') }}</p>
                        <div class="mt-4 flex items-center gap-2 text-ash-dark text-xs font-mono">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ __("~4 min") }}</span>
                        </div>
                    </div>
                </div>

                <!-- Video 3 -->
                <div class="card-void corner-cut overflow-hidden group">
                    <div class="relative aspect-video bg-void-light">
                        <video class="w-full h-full object-cover" controls poster="" preload="metadata">
                            <source src="/videos/03-Add_EA_Modify_Settings.mp4" type="video/mp4">
                        </video>
                        <div class="absolute top-3 left-3">
                            <span class="badge-amber px-2 py-1 rounded text-xs">03</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-serif font-bold text-bone mb-2">{{ __('Adicionar EA e Configurar') }}</h3>
                        <p class="text-ash text-sm leading-relaxed">{{ __('Instalação do Expert Advisor, configuração dos setfiles e modificação de parâmetros. Tudo o que precisas para começar.') }}</p>
                        <div class="mt-4 flex items-center gap-2 text-ash-dark text-xs font-mono">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ __("~8 min") }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="mt-16 text-center">
                <p class="text-ash text-sm mb-6">{{ __('Pronto para equipar o teu arsenal?') }}</p>
                <a href="{{ route('products', ['locale' => app()->getLocale()]) }}" class="btn-amber px-10 py-4 text-sm corner-cut">
                    {{ __('Ver Arsenal') }}
                </a>
            </div>
        </div>
    </section>
</x-app-layout>
