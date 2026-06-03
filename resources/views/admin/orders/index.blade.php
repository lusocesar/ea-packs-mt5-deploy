@extends('admin.layout')

@section('title', 'Pedidos')

@section('content')
    <h1 class="text-2xl font-serif font-bold text-bone mb-6">Pedidos</h1>

    <div class="flex gap-2 mb-4">
        <form method="GET" class="flex gap-2">
            <select name="status" class="bg-void border border-amber/20 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-amber">
                <option value="">Todos os estados</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pendente</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Pago</option>
                <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Reembolsado</option>
            </select>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Pesquisar..." class="bg-void border border-amber/20 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-amber">
            <button type="submit" class="bg-amber/20 text-amber px-3 py-1.5 rounded text-sm hover:bg-amber/30 transition">Filtrar</button>
        </form>
    </div>

    <div class="bg-void-light border border-amber/10 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-void/50 text-ash text-xs uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">ID</th>
                    <th class="px-4 py-3 text-left">Cliente</th>
                    <th class="px-4 py-3 text-left">Produto</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-left">Data</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber/5">
                @forelse($orders as $order)
                    <tr class="hover:bg-amber/5">
                        <td class="px-4 py-3 font-mono text-ash">#{{ $order->id }}</td>
                        <td class="px-4 py-3">{{ $order->user?->email ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $order->product?->name_pt ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">€{{ number_format($order->total_cents / 100, 2) }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block px-2 py-0.5 rounded text-xs
                                @match($order->status)
                                    @case('paid') bg-emerald-900/40 text-emerald-300 @break
                                    @case('refunded') bg-amber-900/40 text-amber @break
                                    @default bg-ash/20 text-ash
                                @endmatch">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-ash">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-ash">Sem pedidos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
@endsection
