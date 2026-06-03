<x-app-layout>
    <!-- ═══════════════════════════════════════
         MANUAL TÁTICO (FAQ)
         ── Dúvidas de campo ──
    ═══════════════════════════════════════ -->
    <section class="py-20 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-16">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Documentação de Campo') }}</span>
                <h1 class="text-5xl lg:text-6xl font-serif font-bold text-bone mb-4">
                    {{ __('Manual Tático') }}
                </h1>
                <p class="text-ash-light text-lg max-w-2xl mx-auto">
                    {{ __('Respostas diretas. Sem rodeios. O que precisas de saber antes de entrar em campo.') }}
                </p>
            </div>

            <!-- FAQ Items -->
            <div class="space-y-4">
                @php
                    $faqs = [
                        [
                            'q' => __('O que é um Expert Advisor?'),
                            'a' => __('Um Expert Advisor (EA) é um bot programado para executar trades automaticamente no MetaTrader 5. Segue regras pré-definidas sem emoção, sem hesitação, 24 horas por dia.')
                        ],
                        [
                            'q' => __('Preciso de saber programar?'),
                            'a' => __('Não. Os nossos bots são armas prontas a usar. Recebes o ficheiro .ex5, o setfile otimizado e um vídeo de 15 minutos que te guia da instalação à primeira operação.')
                        ],
                        [
                            'q' => __('Funciona em qualquer broker?'),
                            'a' => __('Sim, desde que o broker suporte MetaTrader 5. Axi, IC Markets, FTMO, The5ers, True Forex Funds — todos testados e aprovados em campo.')
                        ],
                        [
                            'q' => __('Quanto capital preciso?'),
                            'a' => __('Recomendamos €200–€1.000 para começar. Os bots respeitam regras de gestão de risco adequadas para contas de funding e contas pessoais.')
                        ],
                        [
                            'q' => __('Posso pedir reembolso?'),
                            'a' => __('Sim. 7 dias de direito de arrependimento legal. Não fazemos perguntas. Se não estiveres satisfeito, devolvemos 100% do investimento.')
                        ],
                        [
                            'q' => __('Recebo updates?'),
                            'a' => __('Sim. Updates gratuitos durante 12 meses. O mercado muda. As nossas armas adaptam-se. Sem custo extra.')
                        ],
                        [
                            'q' => __('Os bots são seguros para prop firms?'),
                            'a' => __('Sim. Sem martingale, sem grid oculto, sem stop virtual. Cada bot foi testado e aprovado para passar nas regras das principais prop firms.')
                        ],
                        [
                            'q' => __('Posso usar em múltiplas contas?'),
                            'a' => __('Cada licença permite uso em até 3 contas MetaTrader 5 simultâneas. Se precisares de mais, contacta o suporte tático.')
                        ],
                        [
                            'q' => __('O que acontece se o mercado mudar?'),
                            'a' => __('Os bots têm gestão de risco integrada. Stop loss em cada trade. Nunca arriscam mais do que o definido no setfile. A automação não elimina o risco, mas elimina a emoção.')
                        ],
                        [
                            'q' => __('Quanto tempo até ver resultados?'),
                            'a' => __('A maioria dos traders vê os primeiros resultados dentro de 1 a 2 semanas. Mas o trading é um jogo de longo prazo. Dá pelo menos 30 dias antes de avaliar.')
                        ]
                    ];
                @endphp

                @foreach($faqs as $index => $faq)
                    <details class="card-void rounded-none corner-cut group">
                        <summary class="flex items-center gap-4 p-6 cursor-pointer list-none">
                            <span class="font-mono text-lg text-amber/40 font-bold w-8">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-bone font-medium flex-grow">{{ $faq['q'] }}</span>
                            <span class="text-amber/40 group-open:rotate-45 transition-transform duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </span>
                        </summary>
                        <div class="px-6 pb-6 pl-14">
                            <p class="text-ash-light leading-relaxed">{{ $faq['a'] }}</p>
                        </div>
                    </details>
                @endforeach
            </div>

            <!-- CTA -->
            <div class="mt-16 text-center">
                <p class="text-ash text-sm mb-6">{{ __('Ainda tens dúvidas? O campo de batalha não espera.') }}</p>
                <a href="{{ route('products', ['locale' => app()->getLocale()]) }}" class="btn-amber px-10 py-4 text-sm corner-cut">
                    {{ __('Ver Arsenal') }}
                </a>
            </div>
        </div>
    </section>
</x-app-layout>
