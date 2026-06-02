<x-app-layout>
    <!-- ═══════════════════════════════════════
         ARSENAL - Página de Produtos
         ── Concentração de força ──
    ═══════════════════════════════════════ -->
    @php
        $packs = App\Models\Product::where('is_active', true)->whereIn('slug', ['pack-starter', 'pack-trader', 'pack-pro'])->orderBy('price_cents')->get();
        $tierMap = [
            'pack-starter' => ['name' => __('Vanguarda'), 'bots' => 3],
            'pack-trader' => ['name' => __('Legião'), 'bots' => 4],
            'pack-pro' => ['name' => __('Imperador'), 'bots' => 5],
        ];
    @endphp
    <section class="py-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-16">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Central de Comando') }}</span>
                <h1 class="text-5xl lg:text-6xl font-serif font-bold text-bone mb-4">
                    {{ __('O Teu Arsenal') }}
                </h1>
                <p class="text-ash-light text-lg max-w-2xl leading-relaxed">
                    {{ __('Cada formação é um sistema de combate otimizado. Não escolhas por preço. Escolhe por poder de fogo.') }}
                </p>
            </div>

            <!-- Risk Disclaimer -->
            <div class="border border-blood/30 bg-blood/5 p-4 rounded mb-8">
                <p class="text-blood text-xs leading-relaxed">
                    <strong>{{ __('Aviso de Risco:') }}</strong> {{ __('O trading envolve risco significativo de perda. Os resultados passados não garantem resultados futuros. Esta não é uma oferta de investimento.') }}
                </p>
            </div>

            <!-- Comparison table (desktop only) -->
            <div class="overflow-x-auto mb-16 hidden md:block">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-amber/10">
                            <th class="py-4 pr-4 text-ash-dark text-xs font-mono uppercase tracking-wider">{{ __('Especificação') }}</th>
                            @foreach($packs as $pack)
                                <th class="py-4 px-4 text-sm font-medium border-l border-amber/10 {{ $pack->slug === 'pack-trader' ? 'text-amber bg-amber/5 border-amber/30' : 'text-bone' }}">{{ $tierMap[$pack->slug]['name'] ?? $pack->localized_name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr class="border-b border-amber/5">
                            <td class="py-4 pr-4 text-ash">{{ __('Bots de Combate') }}</td>
                            @foreach($packs as $pack)
                                <td class="py-4 px-4 border-l border-amber/10 {{ $pack->slug === 'pack-trader' ? 'text-amber bg-amber/5 font-mono font-bold border-amber/30' : 'text-ash-light' }}">{{ count($pack->bots ?? []) }}</td>
                            @endforeach
                        </tr>
                        <tr class="border-b border-amber/5">
                            <td class="py-4 pr-4 text-ash">{{ __('Setfiles Otimizados') }}</td>
                            @foreach($packs as $pack)
                                <td class="py-4 px-4 border-l border-amber/10 {{ $pack->slug === 'pack-trader' ? 'bg-amber/5 border-amber/30' : '' }}"><svg class="w-5 h-5 text-amber" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg></td>
                            @endforeach
                        </tr>
                        <tr class="border-b border-amber/5">
                            <td class="py-4 pr-4 text-ash">{{ __('Manual + Vídeo') }}</td>
                            @foreach($packs as $pack)
                                <td class="py-4 px-4 border-l border-amber/10 {{ $pack->slug === 'pack-trader' ? 'bg-amber/5 border-amber/30' : '' }}"><svg class="w-5 h-5 text-amber" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg></td>
                            @endforeach
                        </tr>
                        <tr class="border-b border-amber/5">
                            <td class="py-4 pr-4 text-ash">{{ __('Suporte 30 Dias') }}</td>
                            @foreach($packs as $pack)
                                <td class="py-4 px-4 border-l border-amber/10 {{ $pack->slug === 'pack-trader' ? 'bg-amber/5 border-amber/30' : '' }}"><svg class="w-5 h-5 text-amber" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg></td>
                            @endforeach
                        </tr>
                        <tr class="border-b border-amber/5">
                            <td class="py-4 pr-4 text-ash">{{ __('Updates 12 Meses') }}</td>
                            @foreach($packs as $pack)
                                <td class="py-4 px-4 border-l border-amber/10 {{ $pack->slug === 'pack-trader' ? 'bg-amber/5 border-amber/30' : '' }}"><svg class="w-5 h-5 text-amber" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg></td>
                            @endforeach
                        </tr>
                        <tr class="border-b border-amber/5">
                            <td class="py-4 pr-4 text-ash">{{ __('Drops Bimensais') }}</td>
                            @foreach($packs as $pack)
                                <td class="py-4 px-4 border-l border-amber/10 {{ $pack->slug === 'pack-trader' ? 'bg-amber/5 border-amber/30' : '' }}">
                                    @if($pack->slug === 'pack-pro')
                                        <svg class="w-5 h-5 text-amber" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    @else
                                        <span class="text-ash-dark">—</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        <tr class="border-b border-amber/5">
                            <td class="py-4 pr-4 text-ash">{{ __('Afiliados 30%') }}</td>
                            @foreach($packs as $pack)
                                <td class="py-4 px-4 border-l border-amber/10 {{ $pack->slug === 'pack-trader' ? 'bg-amber/5 border-amber/30' : '' }}">
                                    @if($pack->slug === 'pack-pro')
                                        <svg class="w-5 h-5 text-amber" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    @else
                                        <span class="text-ash-dark">—</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="py-6 pr-4 text-bone font-medium">{{ __('Investimento') }}</td>
                            @foreach($packs as $pack)
                                <td class="py-6 px-4 border-l border-amber/10 {{ $pack->slug === 'pack-trader' ? 'bg-amber/5 border-amber/30' : '' }}">
                                    <span class="stat-number text-2xl">{{ $pack->price_eur }}</span>
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Cards below -->
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($packs as $pack)
                    @php
                        $isFeatured = $pack->slug === 'pack-trader';
                        $tierName = match($pack->slug) {
                            'pack-starter' => __('Vanguarda'),
                            'pack-trader' => __('Legião'),
                            'pack-pro' => __('Imperador'),
                            default => $pack->name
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
                        <div class="{{ $isFeatured ? 'card-featured' : 'card-void' }} p-8 corner-cut flex flex-col">
                        <div class="mb-4">
                            <span class="font-mono text-xs text-ash-dark uppercase tracking-widest">{{ __('Nível') }} {{ $loop->iteration }}</span>
                            <h3 class="text-2xl font-serif font-bold text-bone mt-1">{{ $tierName }}</h3>
                        </div>
                        <div class="mb-6">
                            <span class="stat-number text-3xl">€{{ number_format($pack->price_cents / 100, 0, ',', '.') }}</span>
                            <span class="text-ash-dark text-sm ml-2">{{ __('uma vez') }}</span>
                        </div>
                        <div class="space-y-3 mt-auto">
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
</x-app-layout>
