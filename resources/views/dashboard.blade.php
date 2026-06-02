<x-app-layout>
    <section class="py-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-12">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em]">{{ __('Central de Comando') }}</span>
                <h1 class="text-4xl lg:text-5xl font-serif font-bold text-bone mt-2">
                    {{ __('Bem-vindo,') }} <span class="text-gradient">{{ $user->name }}</span>
                </h1>
                <p class="text-ash-light mt-3 max-w-xl">{{ __('Pronto para a batalha? O mercado não espera.') }}</p>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-12">
                <div class="card-void corner-cut p-6 text-center">
                    <div class="stat-number text-3xl">{{ $stats['purchases'] }}</div>
                    <div class="text-ash-dark text-xs font-mono uppercase tracking-wider mt-2">{{ __('Compras') }}</div>
                </div>
                <div class="card-void corner-cut p-6 text-center">
                    <div class="stat-number text-3xl">{{ $stats['downloads'] }}</div>
                    <div class="text-ash-dark text-xs font-mono uppercase tracking-wider mt-2">{{ __('Downloads') }}</div>
                </div>
                <div class="card-void corner-cut p-6 text-center">
                    <div class="stat-number text-3xl">{{ $stats['days_since_registration'] }}</div>
                    <div class="text-ash-dark text-xs font-mono uppercase tracking-wider mt-2">{{ __('Dias de Campanha') }}</div>
                </div>
                <div class="card-void corner-cut p-6 text-center">
                    <div class="stat-number text-3xl">{{ $stats['active_license'] ? '✓' : '—' }}</div>
                    <div class="text-ash-dark text-xs font-mono uppercase tracking-wider mt-2">{{ __('Licença Ativa') }}</div>
                </div>
            </div>

            <!-- Orders -->
            <div class="card-void corner-cut p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-serif font-bold text-bone">{{ __('As tuas Compras') }}</h2>
                        <p class="text-ash text-sm mt-1">{{ __('Gere as tuas licenças e downloads.') }}</p>
                    </div>
                    <a href="{{ route('products', ['locale' => app()->getLocale()]) }}" class="btn-outline px-4 py-2 text-xs corner-cut">
                        {{ __('Ver Arsenal') }}
                    </a>
                </div>

                @if($stats['purchases'] > 0)
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($orders as $order)
                            @php
                                $license = $licenses->firstWhere('order_id', $order->id);
                            @endphp
                            <div class="card-void corner-cut p-5 border border-amber/10 hover:border-amber/30 transition">
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="font-serif font-bold text-bone">{{ $order->product->localized_name }}</h3>
                                    @if($license?->is_built)
                                        <span class="badge-amber px-2 py-1 rounded text-xs">{{ __('Pronto') }}</span>
                                    @elseif(!empty($license?->account_numbers))
                                        <span class="text-amber text-xs font-mono">{{ __('A preparar') }}</span>
                                    @else
                                        <span class="text-blood text-xs font-mono">{{ __('Pendente') }}</span>
                                    @endif
                                </div>
                                <p class="text-ash text-sm mb-4 line-clamp-2">{{ $order->product->localized_description }}</p>

                                @if($license?->is_built)
                                    <a href="{{ route('library', ['locale' => app()->getLocale()]) }}" class="block w-full text-center btn-amber py-2 text-xs corner-cut">
                                        {{ __('Download') }}
                                    </a>
                                @elseif($license && empty($license->account_numbers))
                                    <a href="{{ route('license.show', ['locale' => app()->getLocale(), 'license' => $license->id]) }}" class="block w-full text-center border border-amber/30 text-amber py-2 text-xs corner-cut hover:bg-amber/10 transition">
                                        {{ __('Associar Conta MT5') }}
                                    </a>
                                @elseif($license && !empty($license->account_numbers) && !$license->is_built)
                                    <div class="text-center py-2 text-amber text-xs">
                                        {{ __('A preparar...') }}
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('license.generate', ['locale' => app()->getLocale(), 'order' => $order->id]) }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-center border border-amber/30 text-amber py-2 text-xs corner-cut hover:bg-amber/10 transition">
                                            {{ __('Gerar Licença') }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-16 h-16 rounded-full bg-amber/10 border border-amber/20 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <h3 class="text-lg font-serif font-bold text-bone">{{ __('Ainda não tens armas no teu arsenal') }}</h3>
                        <p class="text-ash text-sm mt-2 max-w-md mx-auto">{{ __('Escolhe uma formação e começa a operar com bots profissionais.') }}</p>
                        <a href="{{ route('products', ['locale' => app()->getLocale()]) }}" class="btn-amber px-6 py-3 text-sm corner-cut inline-block mt-4">
                            {{ __('Equipar-me Agora') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-app-layout>
