<x-app-layout>
    <!-- NOTE: $product is injected by the controller (routes/.web.php) -->
    @section('title', ($product->{'name_' . app()->getLocale()} ?? $product->name_pt) . ' — EApacksMT5')
    @section('meta_description', Str::limit($product->{'description_' . app()->getLocale()} ?? $product->description_pt, 160))

    @php
        $product = App\Models\Product::where('slug', $pack)->firstOrFail();
        $locale = app()->getLocale();
        $name = $product->{'name_' . $locale} ?? $product->name_pt;
        $description = $product->{'description_' . $locale} ?? $product->description_pt;
        $tierName = match($product->slug) {
            'pack-starter' => __('Vanguarda'),
            'pack-trader' => __('Legião'),
            'pack-pro' => __('Imperador'),
            default => $name
        };
        $tierClass = match($product->slug) {
            'pack-starter' => 'border-l-amber/20',
            'pack-trader' => 'border-l-amber',
            'pack-pro' => 'border-l-amber/40',
            default => 'border-l-amber/20'
        };
    @endphp

    <!-- ═══════════════════════════════════════
         FICHA TÉCNICA DE ARMAMENTO
         ── Especificações de combate ──
    ═══════════════════════════════════════ -->
    <section class="py-16 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <div class="mb-8 flex items-center gap-2 text-xs font-mono text-ash-dark uppercase tracking-wider">
                <a href="{{ route('home', ['locale' => $locale]) }}" class="hover:text-amber transition">{{ __('Base') }}</a>
                <span>/</span>
                <a href="{{ route('products', ['locale' => $locale]) }}" class="hover:text-amber transition">{{ __('Arsenal') }}</a>
                <span>/</span>
                <span class="text-amber">{{ $tierName }}</span>
            </div>

            <div class="grid lg:grid-cols-5 gap-12">
                <!-- Left: Product Info -->
                <div class="lg:col-span-3">
                    <div class="mb-8">
                        <span class="badge-amber px-3 py-1.5 rounded text-xs mb-4 inline-block">{{ __('Ficha Técnica') }} #{{ strtoupper(substr($product->slug, -3)) }}</span>
                        <h1 class="text-4xl lg:text-5xl font-serif font-bold text-bone mb-4">
                            {{ $tierName }}
                        </h1>
                        <p class="text-ash-light text-lg leading-relaxed">{{ $description }}</p>
                    </div>

                    <!-- Arsenal contents -->
                    <div class="card-void p-8 corner-cut mb-8 border-l-2 {{ $tierClass }}">
                        <h3 class="font-mono text-xs text-amber uppercase tracking-[0.2em] mb-6">{{ __('Composição do Arsenal') }}</h3>
                        <div class="space-y-4">
                            @foreach($product->bots ?? [] as $bot)
                                <div class="flex items-start gap-4 p-4 bg-void-light/50 corner-cut">
                                    <div class="w-8 h-8 flex items-center justify-center border border-amber/20 rounded flex-shrink-0">
                                        <span class="font-mono text-amber text-xs">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                    <div>
                                        <h4 class="text-bone font-medium">{{ $bot }}</h4>
                                        <p class="text-ash-dark text-xs mt-1">{{ __('Bot .ex5 pronto para MetaTrader 5') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Additional equipment -->
                    <div class="card-void p-8 corner-cut mb-8">
                        <h3 class="font-mono text-xs text-amber uppercase tracking-[0.2em] mb-6">{{ __('Equipamento Adicional') }}</h3>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="flex items-center gap-3 p-4 bg-void-light/50 corner-cut">
                                <svg class="w-5 h-5 text-amber flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <div>
                                    <h4 class="text-bone text-sm font-medium">{{ __('Manual Tático PDF') }}</h4>
                                    <p class="text-ash-dark text-xs">{{ __('Guia completo de instalação') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-4 bg-void-light/50 corner-cut">
                                <svg class="w-5 h-5 text-amber flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <div>
                                    <h4 class="text-bone text-sm font-medium">{{ __('Vídeo de Instalação') }}</h4>
                                    <p class="text-ash-dark text-xs">{{ __('15 minutos passo-a-passo') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-4 bg-void-light/50 corner-cut">
                                <svg class="w-5 h-5 text-amber flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                <div>
                                    <h4 class="text-bone text-sm font-medium">{{ __('Setfiles Otimizados') }}</h4>
                                    <p class="text-ash-dark text-xs">{{ __('Configurações prontas .set') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-4 bg-void-light/50 corner-cut">
                                <svg class="w-5 h-5 text-amber flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zM12 9v4m0 4h.01"/></svg>
                                <div>
                                    <h4 class="text-bone text-sm font-medium">{{ __('Suporte Tático 30 Dias') }}</h4>
                                    <p class="text-ash-dark text-xs">{{ __('Assistência direta por email') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-4 bg-void-light/50 corner-cut">
                                <svg class="w-5 h-5 text-amber flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                <div>
                                    <h4 class="text-bone text-sm font-medium">{{ __('Updates 12 Meses') }}</h4>
                                    <p class="text-ash-dark text-xs">{{ __('Melhorias sem custo extra') }}</p>
                                </div>
                            </div>
                            @if($product->slug === 'pack-pro')
                                <div class="flex items-center gap-3 p-4 bg-void-light/50 corner-cut">
                                    <svg class="w-5 h-5 text-amber flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <div>
                                        <h4 class="text-bone text-sm font-medium">{{ __('Programa Afiliados 30%') }}</h4>
                                        <p class="text-ash-dark text-xs">{{ __('Ganha ao recomendar') }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-4 bg-void-light/50 corner-cut">
                                    <svg class="w-5 h-5 text-amber flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    <div>
                                        <h4 class="text-bone text-sm font-medium">{{ __('Drops Bimensais') }}</h4>
                                        <p class="text-ash-dark text-xs">{{ __('Novos bots a cada 2 meses') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Simulação de Batalha -->
                    <div class="card-void p-8 corner-cut">
                        <h3 class="font-mono text-xs text-amber uppercase tracking-[0.2em] mb-6">{{ __('Simulação de Batalha') }}</h3>
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div class="text-center p-4 bg-void-light/50 corner-cut">
                                <div class="font-mono text-2xl text-amber font-bold mb-1">{{ $product->slug === 'pack-pro' ? '5-15%' : ($product->slug === 'pack-trader' ? '3-8%' : '2-5%') }}</div>
                                <div class="text-ash-dark text-xs">{{ __('Retorno Mensal Estimado') }}</div>
                            </div>
                            <div class="text-center p-4 bg-void-light/50 corner-cut">
                                <div class="font-mono text-2xl text-amber font-bold mb-1">&lt;{{ $product->slug === 'pack-pro' ? '8%' : '5%' }}</div>
                                <div class="text-ash-dark text-xs">{{ __('Drawdown Máximo') }}</div>
                            </div>
                            <div class="text-center p-4 bg-void-light/50 corner-cut">
                                <div class="font-mono text-2xl text-amber font-bold mb-1">1:{{ $product->slug === 'pack-pro' ? '3' : '2' }}</div>
                                <div class="text-ash-dark text-xs">{{ __('Ratio Risco/Retorno') }}</div>
                            </div>
                        </div>
                        <p class="text-ash-dark text-xs mt-4 italic">{{ __('Resultados passados não garantem resultados futuros. Cada trader é responsável pela sua gestão de capital.') }}</p>
                    </div>
                </div>

                <!-- Right: Buy Box (sticky) -->
                <div class="lg:col-span-2">
                    <div class="lg:sticky lg:top-24">
                        <div class="card-featured p-8 corner-cut">
                            <div class="mb-6">
                                <span class="font-mono text-xs text-ash-dark uppercase tracking-widest">{{ __('Investimento em Equipamento') }}</span>
                                <div class="stat-number text-5xl mt-2">€{{ number_format($product->price_cents / 100, 0, ',', '.') }}</div>
                                <p class="text-ash-dark text-sm mt-1">{{ __('Pagamento único. Sem subscrição.') }}</p>
                            </div>

                            <div class="space-y-3 mb-8">
                                <div class="flex items-center gap-3 text-sm text-ash-light">
                                    <svg class="w-4 h-4 text-amber" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    <span>{{ __('Download imediato após pagamento') }}</span>
                                </div>
                                <div class="flex items-center gap-3 text-sm text-ash-light">
                                    <svg class="w-4 h-4 text-amber" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    <span>{{ __('Licença vitalícia + 12 meses updates') }}</span>
                                </div>
                                <div class="flex items-center gap-3 text-sm text-ash-light">
                                    <svg class="w-4 h-4 text-amber" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    <span>{{ __('Suporte técnico 30 dias') }}</span>
                                </div>
                            </div>

                            <a href="{{ route('checkout', ['locale' => app()->getLocale(), 'slug' => $pack]) }}" class="block w-full text-center btn-amber py-4 text-sm corner-cut mb-4">
                                {{ __('Equipar-me Agora') }}
                            </a>

                            <div class="text-center mb-4">
                                <p class="text-xs text-ash-dark font-mono">{{ __('Pagamento seguro via Stripe') }}</p>
                            </div>

                            <div class="border border-blood/30 bg-blood/5 p-3 corner-cut mb-4">
                                <p class="text-blood text-xs leading-relaxed">
                                    <strong>{{ __('Aviso de Risco:') }}</strong> {{ __('O trading envolve risco significativo de perda. Os resultados passados não garantem resultados futuros. Esta não é uma oferta de investimento. Só deves operar com capital que podes perder.') }}
                                </p>
                            </div>

                            <div class="mt-6 pt-6 border-t border-amber/10">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-ash-dark text-xs font-mono">{{ __('Licenças Q2') }}</span>
                                    <span class="text-blood text-xs font-mono">{{ __('47 restantes') }}</span>
                                </div>
                                <div class="h-1 bg-void-light rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-blood to-amber" style="width: 76%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Guarantee box -->
                        <div class="card-void p-6 corner-cut mt-4">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 flex items-center justify-center border border-amber/20 rounded">
                                    <svg class="w-5 h-5 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <div>
                                    <h4 class="text-bone text-sm font-medium">{{ __('Garantia de Campo') }}</h4>
                                    <p class="text-ash-dark text-xs">{{ __('7 dias de direito de arrependimento legal') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
