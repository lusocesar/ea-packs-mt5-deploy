@extends('admin.layout')

@section('title', 'Blacklist')

@section('content')
    <h1 class="text-2xl font-serif font-bold text-bone mb-6">Blacklist</h1>

    {{-- Add form --}}
    <form method="POST" action="{{ route('admin.blacklist.store') }}" class="bg-void-light border border-amber/10 rounded p-4 mb-6 flex flex-wrap gap-3 items-end">
        @csrf
        <div>
            <label class="block text-xs font-mono text-ash uppercase mb-1">Tipo</label>
            <select name="type" required class="bg-void border border-amber/20 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-amber">
                <option value="account_number">Conta MT5</option>
                <option value="broker_server">Broker</option>
                <option value="ip_address">IP</option>
                <option value="email">Email</option>
            </select>
        </div>
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-mono text-ash uppercase mb-1">Valor</label>
            <input type="text" name="value" required class="w-full bg-void border border-amber/20 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-amber">
        </div>
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-mono text-ash uppercase mb-1">Motivo</label>
            <input type="text" name="reason" class="w-full bg-void border border-amber/20 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-amber">
        </div>
        <button type="submit" class="bg-blood/20 border border-blood/30 text-blood px-4 py-1.5 rounded text-sm font-medium hover:bg-blood/30 transition">
            + Banir
        </button>
    </form>

    {{-- Filters --}}
    <div class="flex gap-2 mb-4">
        <form method="GET" class="flex gap-2">
            <select name="type" class="bg-void border border-amber/20 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-amber">
                <option value="">Todos os tipos</option>
                <option value="account_number" {{ request('type') === 'account_number' ? 'selected' : '' }}>Conta MT5</option>
                <option value="broker_server" {{ request('type') === 'broker_server' ? 'selected' : '' }}>Broker</option>
                <option value="ip_address" {{ request('type') === 'ip_address' ? 'selected' : '' }}>IP</option>
                <option value="email" {{ request('type') === 'email' ? 'selected' : '' }}>Email</option>
            </select>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Pesquisar..." class="bg-void border border-amber/20 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-amber">
            <button type="submit" class="bg-amber/20 text-amber px-3 py-1.5 rounded text-sm hover:bg-amber/30 transition">Filtrar</button>
        </form>
    </div>

    <div class="bg-void-light border border-amber/10 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-void/50 text-ash text-xs uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Tipo</th>
                    <th class="px-4 py-3 text-left">Valor</th>
                    <th class="px-4 py-3 text-left">Motivo</th>
                    <th class="px-4 py-3 text-left">Data</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber/5">
                @forelse($entries as $entry)
                    <tr class="hover:bg-amber/5">
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-0.5 rounded text-xs bg-amber/10 text-amber">{{ $entry->type }}</span>
                        </td>
                        <td class="px-4 py-3 font-mono">{{ $entry->value }}</td>
                        <td class="px-4 py-3 text-ash">{{ $entry->reason ?? '—' }}</td>
                        <td class="px-4 py-3 text-ash">{{ $entry->banned_at?->format('d/m/Y H:i') ?? $entry->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.blacklist.destroy', $entry) }}" onsubmit="return confirm('Remover esta entrada?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-ash hover:text-blood text-xs">Remover</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-ash">Blacklist vazia.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $entries->links() }}
    </div>
@endsection
