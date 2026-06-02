<x-app-layout>
    <section class="py-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em]">{{ __('Arsenal Pessoal') }}</span>
                <h1 class="text-4xl lg:text-5xl font-serif font-bold text-bone mt-2">{{ __('Biblioteca') }}</h1>
                <p class="text-ash-light mt-3">{{ __('Os teus bots prontos a usar.') }}</p>
            </div>

            @if($orders->isEmpty())
                <div class="card-void corner-cut p-12 text-center">
                    <div class="w-20 h-20 rounded-full bg-amber/10 border border-amber/20 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <h2 class="text-2xl font-serif font-bold text-bone">{{ __('Ainda não tens armas no teu arsenal') }}</h2>
                    <p class="text-ash text-sm mt-3 max-w-md mx-auto">{{ __('Escolhe uma formação e começa a operar com bots profissionais.') }}</p>
                    <a href="{{ route('products', ['locale' => app()->getLocale()]) }}" class="btn-amber px-8 py-4 text-sm corner-cut inline-block mt-6">
                        {{ __('Equipar-me Agora') }}
                    </a>
                </div>
            @else
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($orders as $order)
                        @php
                            $license = $licenses->firstWhere('order_id', $order->id);
                        @endphp
                        <div class="card-void corner-cut p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <span class="font-mono text-xs text-ash-dark uppercase tracking-widest">{{ $order->product->price_eur }}</span>
                                    <h3 class="text-xl font-serif font-bold text-bone mt-1">{{ $order->product->localized_name }}</h3>
                                </div>
                                @if($license?->is_built)
                                    <span class="badge-amber px-2 py-1 rounded text-xs">{{ __('Pronto') }}</span>
                                @elseif(!empty($license?->account_numbers))
                                    <span class="text-amber text-xs font-mono">{{ __('A preparar') }}</span>
                                @else
                                    <span class="text-blood text-xs font-mono">{{ __('Pendente') }}</span>
                                @endif
                            </div>
                            <p class="text-ash text-sm mb-4">{{ $order->product->localized_description }}</p>

                            @if($license?->is_built)
                                <div class="space-y-2">
                                    @foreach($order->product->bots ?? [] as $bot)
                                        <a href="{{ route('download.file', ['locale' => app()->getLocale(), 'product' => $order->product_id, 'filename' => $bot . '.ex5']) }}" class="flex items-center justify-center gap-2 w-full text-center btn-amber py-3 text-sm corner-cut">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            {{ __('Download') }} {{ $bot }}
                                        </a>
                                    @endforeach
                                </div>
                            @elseif($license && empty($license->account_numbers))
                                <a href="{{ route('license.show', ['locale' => app()->getLocale(), 'license' => $license->id]) }}" class="block w-full text-center border border-amber/30 text-amber py-3 text-sm corner-cut hover:bg-amber/10 transition">
                                    {{ __('Associar Conta MT5') }}
                                </a>
                            @elseif($license && !empty($license->account_numbers) && !$license->is_built)
                                <div class="text-center py-4">
                                    <svg class="w-6 h-6 text-amber animate-spin mx-auto mb-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                    <p class="text-amber text-xs">{{ __('A preparar o teu EA...') }}</p>
                                </div>
                            @else
                                <form method="POST" action="{{ route('license.generate', ['locale' => app()->getLocale(), 'order' => $order->id]) }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-center border border-amber/30 text-amber py-3 text-sm corner-cut hover:bg-amber/10 transition">
                                        {{ __('Gerar Licença') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
