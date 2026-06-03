<x-app-layout>
    <section class="py-20 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-12 text-center">
                <span class="font-mono text-xs text-amber uppercase tracking-[0.3em]">{{ __('Área Exclusiva') }}</span>
                <h1 class="text-4xl lg:text-5xl font-serif font-bold text-bone mt-2">{{ __('Drops de Combate') }}</h1>
                <p class="text-ash-light mt-3 max-w-xl mx-auto">{{ __('Bots novos a cada 2 meses. Exclusivo para membros Pro.') }}</p>
            </div>

            @if($drops->isEmpty())
                <div class="card-void corner-cut p-12 text-center">
                    <div class="w-20 h-20 rounded-full bg-amber/10 border border-amber/20 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    </div>
                    <h2 class="text-2xl font-serif font-bold text-bone">{{ __('Novos drops em breve') }}</h2>
                    <p class="text-ash text-sm mt-3 max-w-md mx-auto">{{ __('O mercado prepara-se. Fica atento para novos bots.') }}</p>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($drops as $drop)
                        <div class="card-void corner-cut p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <span class="font-mono text-xs text-ash-dark uppercase tracking-widest">{{ $drop->drop_date->format('d/m/Y') }}</span>
                                <h3 class="text-xl font-serif font-bold text-bone mt-1">{{ $drop->name }}</h3>
                                <p class="text-ash text-sm mt-1">{{ $drop->description }}</p>
                            </div>
                            @if($drop->file_path)
                                <a href="{{ asset('storage/' . $drop->file_path) }}" class="btn-amber px-4 py-2 text-xs corner-cut">
                                    {{ __('Download') }}
                                </a>
                            @else
                                <button class="btn-amber px-4 py-2 text-xs corner-cut opacity-50 cursor-not-allowed">
                                    {{ __('Download') }}
                                </button>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
