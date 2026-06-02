<x-app-layout>
    <section class="py-20 relative">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-10">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Confirmação de Compra') }}</span>
                <h1 class="text-3xl lg:text-4xl font-serif font-bold text-bone mb-4">{{ __('Revisão Final') }}</h1>
                <p class="text-ash-light text-sm">{{ __('Confirma os detalhes antes de prosseguir para o pagamento seguro.') }}</p>
            </div>

            <!-- Product Summary -->
            <div class="card-void p-6 corner-cut mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="font-mono text-xs text-ash-dark uppercase tracking-widest">{{ __('Produto') }}</span>
                        <h2 class="text-xl font-serif font-bold text-bone mt-1">{{ $product->localized_name }}</h2>
                    </div>
                    <div class="text-right">
                        <span class="stat-number text-2xl">€{{ number_format($product->price_cents / 100, 0, ',', '.') }}</span>
                    </div>
                </div>
                <p class="text-ash-light text-sm">{{ $product->localized_description }}</p>
            </div>

            <!-- Risk Disclaimer -->
            <div class="border border-blood/30 bg-blood/5 p-4 rounded mb-6">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-blood flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <div>
                        <p class="text-blood text-sm font-medium mb-1">{{ __('Aviso de Risco') }}</p>
                        <p class="text-blood text-xs leading-relaxed">
                            {{ __('O trading envolve risco significativo de perda. Os resultados passados não garantem resultados futuros. Esta não é uma oferta de investimento. Só deves operar com capital que podes perder. Não garantimos lucros nem resultados específicos.') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Terms & Confirm Form -->
            <form method="POST" action="{{ route('checkout.process', ['locale' => app()->getLocale(), 'slug' => $product->slug]) }}" class="card-void p-6 corner-cut">
                @csrf

                <div class="space-y-4 mb-6">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="terms_accepted" value="1" required
                            class="mt-0.5 w-4 h-4 border border-amber/30 rounded bg-void-light text-amber focus:ring-amber focus:ring-1">
                        <span class="text-ash text-xs leading-relaxed">
                            {{ __('Li e aceito os') }} <a href="{{ route('terms', ['locale' => app()->getLocale()]) }}" target="_blank" class="text-amber hover:underline">{{ __('Termos de Serviço') }}</a>, <a href="{{ route('privacy', ['locale' => app()->getLocale()]) }}" target="_blank" class="text-amber hover:underline">{{ __('Política de Privacidade') }}</a> {{ __('e a') }} <a href="{{ route('refund', ['locale' => app()->getLocale()]) }}" target="_blank" class="text-amber hover:underline">{{ __('Política de Reembolso') }}</a>. {{ __('Confirmo que tenho pelo menos 18 anos e compreendo os riscos do trading.') }}
                        </span>
                    </label>
                    @error('terms_accepted')
                        <p class="text-blood text-xs">{{ $message }}</p>
                    @enderror

                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="risk_acknowledged" value="1" required
                            class="mt-0.5 w-4 h-4 border border-amber/30 rounded bg-void-light text-amber focus:ring-amber focus:ring-1">
                        <span class="text-ash text-xs leading-relaxed">
                            {{ __('Confirmo que compreendo que o trading envolve risco significativo de perda e que não investirei capital que não posso perder.') }}
                        </span>
                    </label>
                    @error('risk_acknowledged')
                        <p class="text-blood text-xs">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <a href="{{ route('product', ['locale' => app()->getLocale(), 'pack' => $product->slug]) }}" class="text-xs text-ash-light hover:text-amber transition">
                        {{ __('← Voltar ao produto') }}
                    </a>
                    <button type="submit" class="btn-amber px-8 py-3 text-sm corner-cut">
                        {{ __('Prosseguir para Pagamento') }}
                    </button>
                </div>

                <div class="mt-4 text-center">
                    <p class="text-xs text-ash-dark font-mono">{{ __('Pagamento seguro via Stripe') }}</p>
                </div>
            </form>
        </div>
    </section>
</x-app-layout>
