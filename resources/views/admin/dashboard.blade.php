@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-serif font-bold text-bone mb-6">Dashboard</h1>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-void-light border border-amber/10 rounded p-4">
            <p class="text-ash text-xs font-mono uppercase">Utilizadores</p>
            <p class="text-2xl font-bold text-bone mt-1">{{ $stats['users'] }}</p>
        </div>
        <div class="bg-void-light border border-amber/10 rounded p-4">
            <p class="text-ash text-xs font-mono uppercase">Pedidos</p>
            <p class="text-2xl font-bold text-bone mt-1">{{ $stats['orders'] }}</p>
        </div>
        <div class="bg-void-light border border-amber/10 rounded p-4">
            <p class="text-ash text-xs font-mono uppercase">Receita (€)</p>
            <p class="text-2xl font-bold text-amber mt-1">{{ number_format($stats['revenue'], 2) }}</p>
        </div>
        <div class="bg-void-light border border-amber/10 rounded p-4">
            <p class="text-ash text-xs font-mono uppercase">Licenças Ativas</p>
            <p class="text-2xl font-bold text-emerald-400 mt-1">{{ $stats['activeLicenses'] }} <span class="text-xs text-ash">/ {{ $stats['licenses'] }}</span></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Orders --}}
        <div class="bg-void-light border border-amber/10 rounded overflow-hidden">
            <div class="px-4 py-3 border-b border-amber/10 flex justify-between items-center">
                <h2 class="text-sm font-mono uppercase text-ash">Pedidos Recentes</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs text-amber hover:underline">Ver todos</a>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-void/50 text-ash text-xs uppercase">
                    <tr>
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">Cliente</th>
                        <th class="px-4 py-2 text-left">Produto</th>
                        <th class="px-4 py-2 text-right">Total</th>
                        <th class="px-4 py-2 text-center">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-amber/5">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-amber/5">
                            <td class="px-4 py-2 font-mono text-ash">#{{ $order->id }}</td>
                            <td class="px-4 py-2">{{ $order->user?->email ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $order->product?->name_pt ?? '—' }}</td>
                            <td class="px-4 py-2 text-right">€{{ number_format($order->total_cents / 100, 2) }}</td>
                            <td class="px-4 py-2 text-center">
                                <span class="inline-block px-2 py-0.5 rounded text-xs {{ $order->status === 'paid' ? 'bg-emerald-900/40 text-emerald-300' : 'bg-amber-900/40 text-amber' }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-4 text-center text-ash">Sem pedidos ainda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Recent Activations --}}
        <div class="bg-void-light border border-amber/10 rounded overflow-hidden">
            <div class="px-4 py-3 border-b border-amber/10 flex justify-between items-center">
                <h2 class="text-sm font-mono uppercase text-ash">Ativações Recentes (24h)</h2>
                <span class="text-xs text-amber">{{ $stats['activations24h'] }} total</span>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-void/50 text-ash text-xs uppercase">
                    <tr>
                        <th class="px-4 py-2 text-left">Licença</th>
                        <th class="px-4 py-2 text-left">Conta</th>
                        <th class="px-4 py-2 text-left">IP</th>
                        <th class="px-4 py-2 text-center">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-amber/5">
                    @forelse($recentActivations as $act)
                        <tr class="hover:bg-amber/5">
                            <td class="px-4 py-2 font-mono text-ash">{{ Str::limit($act->license?->license_key ?? '—', 16) }}</td>
                            <td class="px-4 py-2">{{ $act->account_number }}</td>
                            <td class="px-4 py-2 text-ash">{{ $act->ip_address }}</td>
                            <td class="px-4 py-2 text-center">
                                <span class="inline-block px-2 py-0.5 rounded text-xs {{ $act->status === 'validated' ? 'bg-emerald-900/40 text-emerald-300' : 'bg-blood/30 text-blood' }}">
                                    {{ $act->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-4 text-center text-ash">Sem ativações recentes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
