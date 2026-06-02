@extends('admin.layout')

@section('title', 'Detalhes da Licença')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.licenses.index') }}" class="text-ash hover:text-bone text-sm">← Voltar</a>
    </div>

    <h1 class="text-2xl font-serif font-bold text-bone mb-6">Licença {{ Str::limit($license->license_key, 16) }}</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-void-light border border-amber/10 rounded p-4 space-y-3">
            <div class="flex justify-between">
                <span class="text-ash text-sm">Cliente</span>
                <span class="text-bone text-sm">{{ $license->user?->email ?? '—' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-ash text-sm">Produto</span>
                <span class="text-bone text-sm">{{ $license->product?->name_pt ?? '—' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-ash text-sm">Ativa</span>
                <span class="text-sm {{ $license->is_active ? 'text-emerald-400' : 'text-blood' }}">{{ $license->is_active ? 'Sim' : 'Não' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-ash text-sm">Expirada</span>
                <span class="text-sm {{ $license->is_expired ? 'text-blood' : 'text-emerald-400' }}">{{ $license->is_expired ? 'Sim' : 'Não' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-ash text-sm">Expira em</span>
                <span class="text-bone text-sm">{{ $license->expires_at?->format('d/m/Y H:i') ?? 'Nunca' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-ash text-sm">Contas autorizadas</span>
                <span class="text-bone text-sm font-mono">{{ implode(', ', $license->account_numbers ?? ['—']) }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-ash text-sm">Brokers autorizados</span>
                <span class="text-bone text-sm font-mono">{{ implode(', ', $license->broker_servers ?? ['—']) }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-ash text-sm">Último contacto</span>
                <span class="text-bone text-sm">{{ $license->last_seen_at?->format('d/m/Y H:i') ?? 'Nunca' }}</span>
            </div>
        </div>

        <div class="flex flex-col gap-4">
            @if($license->is_active)
                <form method="POST" action="{{ route('admin.licenses.revoke', $license) }}">
                    @csrf
                    <button type="submit" onclick="return confirm('Revogar esta licença?')" class="w-full bg-blood/20 border border-blood/30 text-blood px-4 py-3 rounded text-sm font-medium hover:bg-blood/30 transition">
                        Revogar Licença
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.licenses.reactivate', $license) }}">
                    @csrf
                    <button type="submit" class="w-full bg-emerald-900/30 border border-emerald-500/30 text-emerald-300 px-4 py-3 rounded text-sm font-medium hover:bg-emerald-900/50 transition">
                        Reativar Licença
                    </button>
                </form>
            @endif
        </div>
    </div>

    <h2 class="text-lg font-serif font-bold text-bone mb-4">Ativações Recentes</h2>
    <div class="bg-void-light border border-amber/10 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-void/50 text-ash text-xs uppercase">
                <tr>
                    <th class="px-4 py-2 text-left">Conta</th>
                    <th class="px-4 py-2 text-left">IP</th>
                    <th class="px-4 py-2 text-center">Estado</th>
                    <th class="px-4 py-2 text-left">Data</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber/5">
                @forelse($license->activations as $act)
                    <tr class="hover:bg-amber/5">
                        <td class="px-4 py-2 font-mono">{{ $act->account_number }}</td>
                        <td class="px-4 py-2 text-ash">{{ $act->ip_address }}</td>
                        <td class="px-4 py-2 text-center">
                            <span class="inline-block px-2 py-0.5 rounded text-xs {{ $act->status === 'validated' ? 'bg-emerald-900/40 text-emerald-300' : 'bg-blood/30 text-blood' }}">
                                {{ $act->status }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-ash">{{ $act->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-4 text-center text-ash">Sem ativações.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
