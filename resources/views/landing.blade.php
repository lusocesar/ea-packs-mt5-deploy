<x-app-layout>
    @section('title', 'EApacksMT5 — Bots Profissionais para MetaTrader 5')
    @section('meta_description', 'Bots de trading algorítmico para MT5 com licenças vitalícias. Alta taxa de acerto, backtests validados, suporte prioritário.')

    @php
        $landingPacks = App\Models\Product::where('is_active', true)->whereIn('slug', ['pack-starter', 'pack-trader', 'pack-pro'])->orderBy('price_cents')->get()->keyBy('slug');
        $landingPrices = [
            'pack-starter' => $landingPacks['pack-starter']->price_eur ?? '€97',
            'pack-trader' => $landingPacks['pack-trader']->price_eur ?? '€147',
            'pack-pro' => $landingPacks['pack-pro']->price_eur ?? '€197',
        ];
    @endphp
    <!-- ═══════════════════════════════════════
         ZONA DE RECONHECIMENTO (Hero)
         ── Conhece-te a ti mesmo ──
    ═══════════════════════════════════════ -->
    <section class="relative min-h-[90vh] flex items-center overflow-hidden">
        <!-- Background topo pattern intensified -->
        <div class="absolute inset-0 topo-bg opacity-50"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-void/50 to-void"></div>

        <!-- Decorative corner elements -->
        <div class="absolute top-24 left-4 w-32 h-32 border-l border-t border-amber/10"></div>
        <div class="absolute bottom-24 right-4 w-32 h-32 border-r border-b border-amber/10"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <!-- Badge -->
                    <div class="mb-6">
                        <span class="badge-amber px-5 py-2 rounded-full text-xs font-extrabold flex items-center gap-1.5 inline-flex">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            {{ __('Estratégia Testada em Campo') }}
                        </span>
                    </div>

                    <h1 class="text-5xl sm:text-6xl lg:text-7xl font-serif font-bold text-bone leading-tight mb-6">
                        {{ __('O Mercado') }}<br>
                        <span class="text-gradient">{{ __('Não Perdoa') }}</span><br>
                        <span class="text-ash text-4xl sm:text-5xl lg:text-6xl italic font-normal">{{ __('os Despreparados') }}</span>
                    </h1>

                    <p class="text-lg text-ash-light leading-relaxed mb-4 max-w-lg">
                        {{ __('90% dos traders perdem dinheiro no primeiro ano. Não por falta de esforço. Por falta de ferramentas.') }}
                    </p>
                    <p class="text-sm text-ash-dark leading-relaxed mb-8 max-w-lg border-l-2 border-amber/30 pl-4">
                        {{ __('Aqueles que dominam as ferramentas certas não precisam lutar pelo lucro. O mercado entrega.') }}
                    </p>

                    <div class="flex flex-wrap gap-4 mb-10">
                        <a href="{{ route('products', ['locale' => app()->getLocale()]) }}" class="btn-amber px-8 py-4 text-sm corner-cut">
                            {{ __('Equipar-me para a Batalha') }}
                        </a>
                        <a href="#estratégia" class="btn-outline px-8 py-4 text-sm corner-cut">
                            {{ __('Conhecer o Terreno') }}
                        </a>
                    </div>

                    <!-- Stats row -->
                    <div class="grid grid-cols-3 gap-4 sm:gap-8">
                        <div>
                            <div class="stat-number text-3xl">1.247</div>
                            <div class="text-ash-dark text-xs font-mono uppercase tracking-wider mt-1">{{ __('Traders Equipados') }}</div>
                        </div>
                        <div>
                            <div class="stat-number text-3xl">12</div>
                            <div class="text-ash-dark text-xs font-mono uppercase tracking-wider mt-1">{{ __('Bots de Combate') }}</div>
                        </div>
                        <div>
                            <div class="stat-number text-3xl">∞</div>
                            <div class="text-ash-dark text-xs font-mono uppercase tracking-wider mt-1">{{ __('Licença Vitalícia') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Right side: Visual composition (desktop) -->
                <div class="hidden lg:block relative">
                    <div class="relative">
                        <!-- Main card -->
                        <div class="card-void p-8 corner-cut relative z-10">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-2 h-2 bg-amber rounded-full animate-pulse-slow"></div>
                                <span class="font-mono text-xs text-amber uppercase tracking-widest">{{ __('Sinal de Combate Ativo') }}</span>
                            </div>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2 border-b border-amber/5">
                                    <span class="text-ash text-sm">{{ __('Vanguarda') }}</span>
                                    <span class="font-mono text-amber text-sm">{{ $landingPrices['pack-starter'] }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-amber/5">
                                    <span class="text-ash text-sm">{{ __('Legião') }}</span>
                                    <span class="font-mono text-amber text-sm">{{ $landingPrices['pack-trader'] }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-bone text-sm font-medium">{{ __('Imperador') }}</span>
                                    <span class="font-mono text-amber text-sm font-bold">{{ $landingPrices['pack-pro'] }}</span>
                                </div>
                            </div>
                            <div class="mt-6 pt-4 border-t border-amber/10">
                                <div class="flex items-center justify-between">
                                    <span class="text-ash-dark text-xs font-mono">{{ __('Licenças Q2') }}</span>
                                    <span class="text-blood text-xs font-mono">{{ __('47 restantes') }}</span>
                                </div>
                                <div class="mt-2 h-1 bg-void-light rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-blood to-amber" style="width: 76%"></div>
                                </div>
                            </div>
                        </div>
                        <!-- Decorative floating element -->
                        <div class="absolute -bottom-4 -right-4 w-full h-full border border-amber/10 corner-cut -z-0"></div>
                    </div>
                </div>

                <!-- Mobile price card -->
                <div class="lg:hidden mt-8">
                    <div class="card-void p-6 corner-cut">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-2 h-2 bg-amber rounded-full animate-pulse-slow"></div>
                            <span class="font-mono text-xs text-amber uppercase tracking-widest">{{ __('Sinal de Combate Ativo') }}</span>
                        </div>
                        <div class="grid grid-cols-3 gap-4 mb-4">
                            <div class="text-center">
                                <span class="text-ash text-xs">{{ __('Vanguarda') }}</span>
                                <span class="block font-mono text-amber text-lg">{{ $landingPrices['pack-starter'] }}</span>
                            </div>
                            <div class="text-center border-x border-amber/10">
                                <span class="text-ash text-xs">{{ __('Legião') }}</span>
                                <span class="block font-mono text-amber text-lg font-bold">{{ $landingPrices['pack-trader'] }}</span>
                            </div>
                            <div class="text-center">
                                <span class="text-bone text-xs font-medium">{{ __('Imperador') }}</span>
                                <span class="block font-mono text-amber text-lg font-bold">{{ $landingPrices['pack-pro'] }}</span>
                            </div>
                        </div>
                        <div class="pt-3 border-t border-amber/10">
                            <div class="flex items-center justify-between">
                                <span class="text-ash-dark text-xs font-mono">{{ __('Licenças Q2') }}</span>
                                <span class="text-blood text-xs font-mono">{{ __('47 restantes') }}</span>
                            </div>
                            <div class="mt-2 h-1 bg-void-light rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-blood to-amber" style="width: 76%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- ═══════════════════════════════════════
         ZONA DO INIMIGO (Problema)
         ── Conhece o teu adversário ──
    ═══════════════════════════════════════ -->
    <section class="py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="font-mono text-xs text-blood uppercase tracking-[0.3em] block mb-4">{{ __('Análise de Inteligência') }}</span>
                    <h2 class="text-4xl lg:text-5xl font-serif font-bold text-bone mb-6 leading-tight">
                        {{ __('O Teu Inimigo') }}<br>
                        <span class="text-gradient-blood">{{ __('Não é o Mercado') }}</span>
                    </h2>
                    <p class="text-ash-light leading-relaxed mb-8">
                        {{ __('Os bancos têm algoritmos. Os fundos têm supercomputadores. Tu tens emoções. Quem ganha?') }}
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-4 bg-void-light border-l-2 border-blood/40">
                            <span class="font-mono text-blood text-lg font-bold">01</span>
                            <div>
                                <h4 class="text-bone font-medium mb-1">{{ __('Emoção') }}</h4>
                                <p class="text-ash text-sm">{{ __('Medo de perder. Ganância de ganhar. O mercado explora ambos.') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-4 bg-void-light border-l-2 border-blood/40">
                            <span class="font-mono text-blood text-lg font-bold">02</span>
                            <div>
                                <h4 class="text-bone font-medium mb-1">{{ __('Indecisão') }}</h4>
                                <p class="text-ash text-sm">{{ __('Entrar tarde. Sair cedo. Ou o oposto. O timing é tudo.') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-4 bg-void-light border-l-2 border-blood/40">
                            <span class="font-mono text-blood text-lg font-bold">03</span>
                            <div>
                                <h4 class="text-bone font-medium mb-1">{{ __('Falta de Sistema') }}</h4>
                                <p class="text-ash text-sm">{{ __('Trade a trade. Sem plano. Sem regras. Sem disciplina.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="card-void p-8 corner-cut">
                        <div class="text-center mb-6">
                            <span class="font-mono text-xs text-amber uppercase tracking-widest">{{ __('Estatísticas de Campo') }}</span>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-ash text-sm">{{ __('Traders que perdem no 1º ano') }}</span>
                                    <span class="font-mono text-blood text-sm font-bold">90%</span>
                                </div>
                                <div class="h-2 bg-void-light rounded-full overflow-hidden">
                                    <div class="h-full bg-blood" style="width: 90%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-ash text-sm">{{ __('Que usam automação') }}</span>
                                    <span class="font-mono text-amber text-sm font-bold">12%</span>
                                </div>
                                <div class="h-2 bg-void-light rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-amber to-amber-light" style="width: 12%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-ash text-sm">{{ __('Dos automatizados que sobrevivem') }}</span>
                                    <span class="font-mono text-bone text-sm font-bold">73%</span>
                                </div>
                                <div class="h-2 bg-void-light rounded-full overflow-hidden">
                                    <div class="h-full bg-bone/60" style="width: 73%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-8 pt-6 border-t border-amber/10 text-center">
                            <p class="text-ash text-sm italic">{{ __('Os números não mentem. A automação é a única vantagem que o trader individual tem.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- ═══════════════════════════════════════
         ZONA DE TERRENO (Como Funciona)
         ── Domina o campo de batalha ──
    ═══════════════════════════════════════ -->
    <section id="estratégia" class="py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Plano de Operações') }}</span>
                <h2 class="text-4xl lg:text-5xl font-serif font-bold text-bone mb-4">
                    {{ __('Três Movimentos. Uma Vitória.') }}
                </h2>
                <p class="text-ash-light max-w-2xl mx-auto">
                    {{ __('Não inventamos a roda. Automatizamos a estratégia que os profissionais usam há décadas.') }}
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <!-- Movimento 1 -->
                <div class="card-void p-8 corner-cut relative group">
                    <div class="absolute top-0 right-0 w-16 h-16 border-t border-r border-amber/10"></div>
                    <div class="font-mono text-5xl text-amber/10 font-bold mb-4">01</div>
                    <h3 class="text-xl font-serif font-bold text-bone mb-3">{{ __('Reconhecimento') }}</h3>
                    <p class="text-ash text-sm leading-relaxed mb-4">
                        {{ __('Escolhes o teu arsenal. Cada pack é uma formação de combate otimizada para um perfil. Não precisas de saber programar.') }}
                    </p>
                    <div class="flex items-center gap-2 text-amber text-sm font-mono">
                        <span class="w-1.5 h-1.5 bg-amber rounded-full"></span>
                        <span>{{ __('3 a 5 bots por pack') }}</span>
                    </div>
                </div>

                <!-- Movimento 2 -->
                <div class="card-void p-8 corner-cut relative group">
                    <div class="absolute top-0 right-0 w-16 h-16 border-t border-r border-amber/10"></div>
                    <div class="font-mono text-5xl text-amber/10 font-bold mb-4">02</div>
                    <h3 class="text-xl font-serif font-bold text-bone mb-3">{{ __('Posicionamento') }}</h3>
                    <p class="text-ash text-sm leading-relaxed mb-4">
                        {{ __('Instalas em 15 minutos com o vídeo passo-a-passo. Os setfiles estão otimizados. Não há configuração complexa.') }}
                    </p>
                    <div class="flex items-center gap-2 text-amber text-sm font-mono">
                        <span class="w-1.5 h-1.5 bg-amber rounded-full"></span>
                        <span>{{ __('MetaTrader 5') }}</span>
                    </div>
                </div>

                <!-- Movimento 3 -->
                <div class="card-void p-8 corner-cut relative group">
                    <div class="absolute top-0 right-0 w-16 h-16 border-t border-r border-amber/10"></div>
                    <div class="font-mono text-5xl text-amber/10 font-bold mb-4">03</div>
                    <h3 class="text-xl font-serif font-bold text-bone mb-3">{{ __('Conquista') }}</h3>
                    <p class="text-ash text-sm leading-relaxed mb-4">
                        {{ __('O bot executa. Tu observas. Sem emoção. Sem hesitação. Sistema puro. Dia após dia.') }}
                    </p>
                    <div class="flex items-center gap-2 text-amber text-sm font-mono">
                        <span class="w-1.5 h-1.5 bg-amber rounded-full"></span>
                        <span>{{ __('24h/5dias automático') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- ═══════════════════════════════════════
         ALERTA DE BATALHA: VPS OBRIGATÓRIO
         ── Preparação de terreno ──
    ═══════════════════════════════════════ -->
    <section class="py-16 relative">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-red-900/20 border border-red-500/30 p-8 corner-cut relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-red-500/10 -mr-16 -mt-16 rounded-full"></div>

                <div class="flex items-start gap-6">
                    <div class="w-12 h-12 bg-red-500/20 border border-red-500/40 flex items-center justify-center shrink-0 corner-cut">
                        <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <h2 class="font-mono text-xl text-red-400 uppercase tracking-wider mb-3">⚠️ {{ __('ATENÇÃO: VPS Obrigatório') }}</h2>
                        <p class="text-ash mb-4">
                            {{ __('Os EAs da EA Packs MT5 são bots de alta frequência que exigem execução 24/7. NÃO funcionam no seu PC — o computador precisa estar ligado permanentemente com MetaTrader 5 aberto.') }}
                        </p>
                        <p class="text-ash mb-6">
                            {{ __('É necessário um servidor VPS (Virtual Private Server) para hospedar o MT5. O VPS NÃO está incluído no preço dos packs. Sugerimos provedores confiáveis como Hetzner Cloud (€4.90/mês) ou Contabo ($6.99/mês).') }}
                        </p>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-red-500/30">
                                        <th class="text-left py-3 px-4 text-red-400 font-mono uppercase text-xs">{{ __('Provedor') }}</th>
                                        <th class="text-left py-3 px-4 text-red-400 font-mono uppercase text-xs">{{ __('Preço/mês') }}</th>
                                        <th class="text-left py-3 px-4 text-red-400 font-mono uppercase text-xs">{{ __('Especificação') }}</th>
                                        <th class="text-left py-3 px-4 text-red-400 font-mono uppercase text-xs">{{ __('Link') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="text-ash">
                                    <tr class="border-b border-white/5">
                                        <td class="py-3 px-4 font-medium">Hetzner Cloud</td>
                                        <td class="py-3 px-4 font-mono">€4.90</td>
                                        <td class="py-3 px-4">2 vCPU, 4 GB RAM, 40 GB SSD</td>
                                        <td class="py-3 px-4"><a href="https://www.hetzner.com/cloud/" target="_blank" rel="noopener noreferrer" class="text-amber hover:text-white transition-colors">{{ __('Ver') }} →</a></td>
                                    </tr>
                                    <tr class="border-b border-white/5">
                                        <td class="py-3 px-4 font-medium">Contabo</td>
                                        <td class="py-3 px-4 font-mono">$6.99</td>
                                        <td class="py-3 px-4">4 vCPU, 8 GB RAM, 50 GB SSD</td>
                                        <td class="py-3 px-4"><a href="https://contabo.com/en/vps/" target="_blank" rel="noopener noreferrer" class="text-amber hover:text-white transition-colors">{{ __('Ver') }} →</a></td>
                                    </tr>
                                    <tr class="border-b border-white/5">
                                        <td class="py-3 px-4 font-medium">MyForexVPS</td>
                                        <td class="py-3 px-4 font-mono">$14.99</td>
                                        <td class="py-3 px-4">Otimizado para MT5, suporte 24/7</td>
                                        <td class="py-3 px-4"><a href="https://myforexvps.com/" target="_blank" rel="noopener noreferrer" class="text-amber hover:text-white transition-colors">{{ __('Ver') }} →</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <p class="text-ash-dark text-xs mt-4">
                            {{ __('* Preços sujeitos a alteração pelos provedores. Recomendamos Hetzner para melhor custo-benefício.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- ═══════════════════════════════════════
         ZONA DE CONCENTRAÇÃO (Arsenal/Packs)
         ── Força decisiva no ponto fraco ──
    ═══════════════════════════════════════ -->
    <section class="py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between mb-16 gap-6">
                <div>
                    <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Arsenal de Combate') }}</span>
                    <h2 class="text-4xl lg:text-5xl font-serif font-bold text-bone">
                        {{ __('Escolhe a Tua') }}<br><span class="text-gradient">{{ __('Formação') }}</span>
                    </h2>
                </div>
                <div class="flex items-center gap-3">
                    <span class="w-2 h-2 bg-blood rounded-full animate-pulse-slow"></span>
                    <span class="text-blood font-mono text-xs uppercase tracking-wider">{{ __('Apenas 47 licenças restantes Q2') }}</span>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6 items-stretch">
                @php
                    $packs = App\Models\Product::where('is_active', true)->whereIn('slug', ['pack-starter', 'pack-trader', 'pack-pro'])->orderBy('price_cents')->get();
                @endphp
                @foreach($packs as $pack)
                    @php
                        $isFeatured = $pack->slug === 'pack-trader';
                        $tierName = match($pack->slug) {
                            'pack-starter' => __('Vanguarda'),
                            'pack-trader' => __('Legião'),
                            'pack-pro' => __('Imperador'),
                            default => $pack->name
                        };
                        $tierDesc = match($pack->slug) {
                            'pack-starter' => __('Formação de reconhecimento. 3 bots essenciais para quem começa.'),
                            'pack-trader' => __('Força principal. 4 bots otimizados para consistência diária.'),
                            'pack-pro' => __('Comando supremo. 5 bots + drops bimensais + afiliados.'),
                            default => $pack->description
                        };
                        $tierClass = match($pack->slug) {
                            'pack-starter' => 'border-l-amber/20',
                            'pack-trader' => 'border-l-amber',
                            'pack-pro' => 'border-l-amber/40',
                            default => 'border-l-amber/20'
                        };
                    @endphp
                    <div class="relative">
                        @if($isFeatured)
                            <div class="absolute -top-3 left-1/2 -translate-x-1/2 z-10">
                                <span class="badge-featured px-5 py-2 rounded-full text-xs font-extrabold flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    {{ __('Preferido') }}
                                </span>
                            </div>
                        @endif
                        <div class="{{ $isFeatured ? 'card-featured' : 'card-void' }} p-8 corner-cut flex flex-col border-l-2 {{ $tierClass }}">

                        <div class="mb-6">
                            <span class="font-mono text-xs text-ash-dark uppercase tracking-widest">{{ __('Nível') }} {{ $loop->iteration }}</span>
                            <h3 class="text-2xl font-serif font-bold text-bone mt-1">{{ $tierName }}</h3>
                            <p class="text-ash text-sm mt-2 leading-relaxed">{{ $tierDesc }}</p>
                        </div>

                        <div class="mb-6">
                            <span class="stat-number text-4xl">€{{ number_format($pack->price_cents / 100, 0, ',', '.') }}</span>
                            <span class="text-ash-dark text-sm ml-2">{{ __('pagamento único') }}</span>
                        </div>

                        <div class="flex-grow space-y-3 mb-8">
                            @foreach($pack->bots ?? [] as $bot)
                                <div class="flex items-center gap-3 text-sm text-ash-light">
                                    <svg class="w-4 h-4 text-amber flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    <span>{{ $bot }}</span>
                                </div>
                            @endforeach
                            <div class="flex items-center gap-3 text-sm text-ash-light">
                                <svg class="w-4 h-4 text-amber flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span>{{ __('Manual PDF + Vídeo') }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-sm text-ash-light">
                                <svg class="w-4 h-4 text-amber flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span>{{ __('Updates 12 meses') }}</span>
                            </div>
                            @if($pack->slug === 'pack-pro')
                                <div class="flex items-center gap-3 text-sm text-amber">
                                    <svg class="w-4 h-4 text-amber flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    <span>{{ __('Afiliados 30% + Drops') }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="space-y-3">
                            <a href="{{ route('checkout', ['locale' => app()->getLocale(), 'slug' => $pack->slug]) }}" class="block w-full text-center {{ $isFeatured ? 'btn-amber' : 'btn-outline' }} py-3.5 text-sm corner-cut">
                                {{ __('Equipar-me Agora') }}
                            </a>
                            <a href="{{ route('product', ['locale' => app()->getLocale(), 'pack' => $pack->slug]) }}" class="block w-full text-center text-ash text-xs font-mono hover:text-amber transition">
                                {{ __('Ver Ficha Técnica') }}
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- ═══════════════════════════════════════
         ZONA DE AUTORIDADE (Prova Social)
         ── O General fala ──
    ═══════════════════════════════════════ -->
    <section class="py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Campanhas Concluídas') }}</span>
                <h2 class="text-4xl lg:text-5xl font-serif font-bold text-bone">
                    {{ __('Estratégia Testada em Campo') }}
                </h2>
            </div>

            <div class="grid md:grid-cols-4 gap-6 mb-16">
                <div class="text-center p-6">
                    <div class="stat-number text-4xl mb-2">1.247</div>
                    <div class="text-ash text-sm">{{ __('Traders Equipados') }}</div>
                </div>
                <div class="text-center p-6">
                    <div class="stat-number text-4xl mb-2">12</div>
                    <div class="text-ash text-sm">{{ __('Bots em Operação') }}</div>
                </div>
                <div class="text-center p-6">
                    <div class="stat-number text-4xl mb-2">4.2</div>
                    <div class="text-ash text-sm">{{ __('Anos de Campanha') }}</div>
                </div>
                <div class="text-center p-6">
                    <div class="stat-number text-4xl mb-2">7</div>
                    <div class="text-ash text-sm">{{ __('Dias Direito Legal') }}</div>
                </div>
            </div>

            <!-- Trust elements -->
            <div class="card-void p-8 corner-cut max-w-3xl mx-auto">
                <div class="grid md:grid-cols-3 gap-6 text-center">
                    <div>
                        <div class="w-12 h-12 mx-auto mb-3 flex items-center justify-center border border-amber/20 rounded">
                            <svg class="w-6 h-6 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h4 class="text-bone text-sm font-medium mb-1">{{ __('Sem Martingale') }}</h4>
                        <p class="text-ash-dark text-xs">{{ __('Gestão de risco rigorosa. Nenhuma técnica de recuperação perigosa.') }}</p>
                    </div>
                    <div>
                        <div class="w-12 h-12 mx-auto mb-3 flex items-center justify-center border border-amber/20 rounded">
                            <svg class="w-6 h-6 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <h4 class="text-bone text-sm font-medium mb-1">{{ __('Prop Firm Ready') }}</h4>
                        <p class="text-ash-dark text-xs">{{ __('Aprovado para funding. Sem grid oculto. Sem stop virtual.') }}</p>
                    </div>
                    <div>
                        <div class="w-12 h-12 mx-auto mb-3 flex items-center justify-center border border-amber/20 rounded">
                            <svg class="w-6 h-6 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </div>
                        <h4 class="text-bone text-sm font-medium mb-1">{{ __('Updates 12 Meses') }}</h4>
                        <p class="text-ash-dark text-xs">{{ __('Melhorias contínuas. Adaptação ao mercado. Sem custo extra.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- ═══════════════════════════════════════
         ZONA DE TREINO (Vídeos)
         ── Academia de Combate ──
    ═══════════════════════════════════════ -->
    <section class="py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between mb-16 gap-6">
                <div>
                    <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Campo de Treino') }}</span>
                    <h2 class="text-4xl lg:text-5xl font-serif font-bold text-bone">
                        {{ __('Aprende a') }} <span class="text-gradient">{{ __('Dominar') }}</span>
                    </h2>
                </div>
                <a href="{{ route('tutoriais', ['locale' => app()->getLocale()]) }}" class="btn-outline px-6 py-3 text-sm corner-cut self-start">
                    {{ __('Ver Todos os Vídeos') }}
                </a>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <!-- Video 1 -->
                <div class="card-void corner-cut overflow-hidden group">
                    <div class="relative aspect-video bg-void-light">
                        <video class="w-full h-full object-cover" controls preload="metadata">
                            <source src="/videos/01-Abrir_MT5_Conta.mp4" type="video/mp4">
                        </video>
                        <div class="absolute top-3 left-3">
                            <span class="badge-amber px-2 py-1 rounded text-xs">01</span>
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="text-base font-serif font-bold text-bone mb-1">{{ __('Abrir Conta MT5') }}</h3>
                        <p class="text-ash text-xs leading-relaxed">{{ __('Cria e configura a tua conta no MetaTrader 5.') }}</p>
                    </div>
                </div>

                <!-- Video 2 -->
                <div class="card-void corner-cut overflow-hidden group">
                    <div class="relative aspect-video bg-void-light">
                        <video class="w-full h-full object-cover" controls preload="metadata">
                            <source src="/videos/02-Add_indicators.mp4" type="video/mp4">
                        </video>
                        <div class="absolute top-3 left-3">
                            <span class="badge-amber px-2 py-1 rounded text-xs">02</span>
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="text-base font-serif font-bold text-bone mb-1">{{ __('Adicionar Indicadores') }}</h3>
                        <p class="text-ash text-xs leading-relaxed">{{ __('Instala indicadores no MT5 para análise técnica.') }}</p>
                    </div>
                </div>

                <!-- Video 3 -->
                <div class="card-void corner-cut overflow-hidden group">
                    <div class="relative aspect-video bg-void-light">
                        <video class="w-full h-full object-cover" controls preload="metadata">
                            <source src="/videos/03-Add_EA_Modify_Settings.mp4" type="video/mp4">
                        </video>
                        <div class="absolute top-3 left-3">
                            <span class="badge-amber px-2 py-1 rounded text-xs">03</span>
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="text-base font-serif font-bold text-bone mb-1">{{ __('Adicionar EA e Configurar') }}</h3>
                        <p class="text-ash text-xs leading-relaxed">{{ __('Instala o bot, configura setfiles e modifica parâmetros.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- ═══════════════════════════════════════
         ZONA FINAL (CTA / Escassez)
         ── A oportunidade de vencer ──
    ═══════════════════════════════════════ -->
    <section class="py-24 relative overflow-hidden">
        <!-- Background glow -->
        <div class="absolute inset-0 bg-gradient-to-t from-blood/5 via-transparent to-transparent"></div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="font-mono text-xs text-blood uppercase tracking-[0.3em] block mb-6">{{ __('Aviso Final') }}</span>
            <h2 class="text-4xl lg:text-6xl font-serif font-bold text-bone mb-6 leading-tight">
                {{ __('A Oportunidade') }}<br>
                <span class="text-gradient">{{ __('Não Espera') }}</span>
            </h2>
            <p class="text-lg text-ash-light mb-4 max-w-2xl mx-auto">
                {{ __('Cada dia sem sistema é um dia em que o mercado te vence. Cada dia com bots é um dia em que tu vences o mercado.') }}
            </p>
            <p class="text-sm text-blood mb-10 font-mono">
                {{ __('Apenas 47 licenças restantes para o Q2 de 2026.') }}
            </p>

            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('products', ['locale' => app()->getLocale()]) }}" class="btn-amber px-10 py-5 text-sm corner-cut">
                    {{ __('Equipar-me Agora') }}
                </a>
            </div>

            <div class="mt-10 flex justify-center gap-6 text-xs text-ash-dark font-mono uppercase tracking-wider">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ __('7 Dias Direito Legal') }}
                </span>
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ __('Download Imediato') }}
                </span>
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ __('Suporte Tático') }}
                </span>
            </div>
        </div>
    </section>
</x-app-layout>
