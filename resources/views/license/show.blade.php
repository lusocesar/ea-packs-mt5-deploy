<x-app-layout>
    <section class="py-20 relative">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em]">{{ __('Licença') }}</span>
                <h1 class="text-4xl lg:text-5xl font-serif font-bold text-bone mt-2">{{ $license->product->localized_name }}</h1>
            </div>

            <div class="card-void corner-cut p-8">
                <div class="space-y-5">
                    <div class="flex justify-between items-center">
                        <span class="font-mono text-xs text-ash-dark uppercase tracking-widest">{{ __('Estado') }}</span>
                        <span>
                            @if($license->is_built)
                                <span class="badge-amber px-2 py-1 rounded text-xs">{{ __('Pronto') }}</span>
                            @elseif(!empty($license->account_numbers))
                                <span class="text-amber text-xs font-mono">{{ __('Em preparação') }}</span>
                            @else
                                <span class="text-blood text-xs font-mono">{{ __('Pendente') }}</span>
                            @endif
                        </span>
                    </div>

                    @if(!empty($license->account_numbers))
                        <div class="flex justify-between items-center">
                            <span class="font-mono text-xs text-ash-dark uppercase tracking-widest">{{ __('Conta(s) MT5') }}</span>
                            <span class="text-bone font-mono text-sm">{{ implode(', ', $license->account_numbers) }}</span>
                        </div>
                    @endif
                    @if(!empty($license->broker_servers))
                        <div class="flex justify-between items-center">
                            <span class="font-mono text-xs text-ash-dark uppercase tracking-widest">{{ __('Broker(s)') }}</span>
                            <span class="text-bone font-mono text-sm">{{ implode(', ', $license->broker_servers) }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between items-center">
                        <span class="font-mono text-xs text-ash-dark uppercase tracking-widest">{{ __('Válida até') }}</span>
                        <span class="text-bone">{{ $license->expires_at?->format('d/m/Y') ?? __('—') }}</span>
                    </div>
                </div>

                @if(empty($license->account_numbers))
                    <div class="border-t border-amber/10 pt-6 mt-6">
                        <form method="POST" action="{{ route('license.update-account', ['locale' => app()->getLocale(), 'license' => $license->id]) }}">
                            @csrf
                            @method('PATCH')

                            <label class="block font-mono text-xs text-ash-dark uppercase tracking-widest mb-2">{{ __('Número da tua Conta MT5') }}</label>
                            <input type="text" name="account_number" required pattern="\d+" title="Apenas números são permitidos. Ex: 12345678"
                                class="w-full bg-void border border-amber/20 rounded px-4 py-3 text-bone placeholder-ash-dark focus:border-amber focus:outline-none mb-3"
                                placeholder="Ex: 12345678">
                            <p class="text-ash text-xs mb-4">{{ __('Abre o MT5 → a conta está no canto superior. Só dígitos.') }}</p>

                            <label class="block font-mono text-xs text-ash-dark uppercase tracking-widest mb-2">{{ __('Servidor/Broker (opcional)') }}</label>
                            <input type="text" name="broker_server"
                                class="w-full bg-void border border-amber/20 rounded px-4 py-3 text-bone placeholder-ash-dark focus:border-amber focus:outline-none mb-3"
                                placeholder="Ex: Axi-Live, FTMO-Live, ICMarkets-Live">
                            <p class="text-ash text-xs mb-4">{{ __('Abre o MT5 → Ver conta → Servidor. Ex: Axi-Live') }}</p>

                            <button type="submit" class="btn-amber px-8 py-3 text-sm corner-cut w-full">
                                {{ __('Confirmar Conta MT5') }}
                            </button>
                        </form>
                    </div>
                @endif

                @if($license->is_built)
                    <div class="border-t border-amber/10 pt-6 mt-6">
                        <a href="{{ route('library', ['locale' => app()->getLocale()]) }}" class="block w-full text-center btn-amber py-3 text-sm corner-cut">
                            {{ __('Ir para Biblioteca → Download') }}
                        </a>
                    </div>
                @elseif(!empty($license->account_numbers))
                    <div class="border-t border-amber/10 pt-6 mt-6 text-center">
                        <div class="w-12 h-12 rounded-full bg-amber/10 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-amber animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                        </div>
                        <p class="text-amber text-sm">{{ __('O teu EA está a ser preparado.') }}</p>
                        <p class="text-ash text-xs mt-1">{{ __('Receberás email quando estiver pronto para download.') }}</p>
                    </div>
                @endif
            </div>

            @if($license->is_built)
                <div class="card-void corner-cut p-6 mt-6">
                    <h3 class="text-lg font-serif font-bold text-bone mb-3">{{ __('Como instalar') }}</h3>
                    <ol class="space-y-2 text-ash text-sm list-decimal list-inside">
                        <li>{{ __('Faz download do .ex5 na Biblioteca') }}</li>
                        <li>{{ __('Abre o MT5 → Ficheiro → Abrir pasta de Dados → MQL5 → Experts') }}</li>
                        <li>{{ __('Cola o .ex5 nessa pasta') }}</li>
                        <li>{{ __('Reinicia o MT5 (ou clica com botão direito em Expert Advisors → Atualizar)') }}</li>
                        <li>{{ __('Arrasta o EA para o gráfico') }}</li>
                        <li>{{ __('Pronto — funciona automaticamente na tua conta') }}</li>
                    </ol>
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
