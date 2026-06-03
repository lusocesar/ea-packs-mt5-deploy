<x-app-layout>
    <section class="py-20 relative">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-12">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em] block mb-4">{{ __('Central de Afiliado') }}</span>
                <h1 class="text-4xl lg:text-5xl font-serif font-bold text-bone mb-4">{{ __('O Teu Território') }}</h1>
                <p class="text-ash-light text-sm">{{ __('Código:') }} <span class="text-amber font-mono font-bold">{{ $affiliate->code }}</span></p>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
                <div class="card-void p-6 corner-cut text-center">
                    <div class="stat-number text-2xl text-amber">€{{ number_format($affiliate->total_earnings_cents / 100, 2, ',', '.') }}</div>
                    <p class="text-ash text-xs mt-2">{{ __('Total Ganho') }}</p>
                </div>
                <div class="card-void p-6 corner-cut text-center">
                    <div class="stat-number text-2xl text-amber">€{{ number_format($pendingEarnings / 100, 2, ',', '.') }}</div>
                    <p class="text-ash text-xs mt-2">{{ __('Pendente') }}</p>
                </div>
                <div class="card-void p-6 corner-cut text-center">
                    <div class="stat-number text-2xl text-amber">€{{ number_format($paidEarnings / 100, 2, ',', '.') }}</div>
                    <p class="text-ash text-xs mt-2">{{ __('Pago') }}</p>
                </div>
                <div class="card-void p-6 corner-cut text-center">
                    <div class="stat-number text-2xl text-amber">{{ $affiliate->total_referrals }}</div>
                    <p class="text-ash text-xs mt-2">{{ __('Vendas') }}</p>
                </div>
            </div>

            <!-- Share Link -->
            <div class="card-featured p-6 corner-cut mb-10">
                <h3 class="text-sm font-mono text-amber uppercase tracking-wider mb-4">{{ __('Link de Partilha') }}</h3>
                <div class="flex gap-3">
                    <input type="text" readonly value="{{ route('home', ['locale' => app()->getLocale()]) }}?ref={{ $affiliate->code }}"
                        class="flex-1 bg-void-light border border-amber/20 rounded px-4 py-3 text-bone text-sm font-mono focus:outline-none"
                        id="affiliate-link">
                    <button onclick="copyAffiliateLink(this)"
                        class="btn-amber px-6 py-3 text-sm corner-cut">
                        {{ __('Copiar') }}
                    </button>
                    <script>
                        function copyAffiliateLink(btn) {
                            const link = document.getElementById('affiliate-link').value;
                            if (navigator.clipboard && navigator.clipboard.writeText) {
                                navigator.clipboard.writeText(link).then(() => {
                                    btn.textContent = '{{ __('Copiado!') }}';
                                    setTimeout(() => btn.textContent = '{{ __('Copiar') }}', 2000);
                                });
                            } else {
                                // Fallback for older browsers / non-secure contexts
                                const ta = document.createElement('textarea');
                                ta.value = link;
                                ta.style.position = 'fixed';
                                ta.style.opacity = '0';
                                document.body.appendChild(ta);
                                ta.select();
                                try {
                                    document.execCommand('copy');
                                    btn.textContent = '{{ __('Copiado!') }}';
                                    setTimeout(() => btn.textContent = '{{ __('Copiar') }}', 2000);
                                } catch (e) {
                                    alert('{{ __('Não foi possível copiar. Seleciona o texto manualmente.') }}');
                                }
                                document.body.removeChild(ta);
                            }
                        }
                    </script>
                </div>
                <p class="text-ash-dark text-xs mt-3">{{ __('Partilha este link. Quando alguém comprar dentro de 30 dias, ganhas comissão.') }}</p>
            </div>

            <!-- Referrals History -->
            <div class="card-void p-6 corner-cut">
                <h3 class="text-sm font-mono text-amber uppercase tracking-wider mb-6">{{ __('Histórico de Vendas') }}</h3>
                @if($affiliate->referrals->isEmpty())
                    <p class="text-ash text-sm text-center py-8">{{ __('Ainda não há vendas. Começa a partilhar o teu link!') }}</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-amber/20">
                                    <th class="py-2 pr-4 text-bone font-medium">{{ __('Data') }}</th>
                                    <th class="py-2 pr-4 text-bone font-medium">{{ __('Produto') }}</th>
                                    <th class="py-2 pr-4 text-bone font-medium">{{ __('Comissão') }}</th>
                                    <th class="py-2 text-bone font-medium">{{ __('Estado') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($affiliate->referrals->sortByDesc('created_at') as $referral)
                                    <tr class="border-b border-amber/5">
                                        <td class="py-3 pr-4 text-ash">{{ $referral->created_at->format('d/m/Y') }}</td>
                                        <td class="py-3 pr-4 text-ash">{{ $referral->order->product->localized_name ?? '-' }}</td>
                                        <td class="py-3 pr-4 text-amber font-mono">€{{ number_format($referral->commission_cents / 100, 2, ',', '.') }}</td>
                                        <td class="py-3">
                                            @if($referral->status === 'pending')
                                                <span class="text-yellow-400 text-xs">{{ __('Pendente') }}</span>
                                            @elseif($referral->status === 'paid')
                                                <span class="text-green-400 text-xs">{{ __('Pago') }}</span>
                                            @else
                                                <span class="text-ash-dark text-xs">{{ __('Cancelado') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-app-layout>
