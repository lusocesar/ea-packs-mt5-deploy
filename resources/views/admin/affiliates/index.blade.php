@extends('admin.layout')

@section('title', 'Afiliados')

@section('content')
    <h1 class="text-2xl font-serif font-bold text-bone mb-6">Afiliados</h1>

    <div class="flex gap-2 mb-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Pesquisar email..." class="bg-void border border-amber/20 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-amber">
            <button type="submit" class="bg-amber/20 text-amber px-3 py-1.5 rounded text-sm hover:bg-amber/30 transition">Pesquisar</button>
        </form>
    </div>

    <div class="bg-void-light border border-amber/10 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-void/50 text-ash text-xs uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Código</th>
                    <th class="px-4 py-3 text-left">Utilizador</th>
                    <th class="px-4 py-3 text-right">Comissão</th>
                    <th class="px-4 py-3 text-right">Referidos</th>
                    <th class="px-4 py-3 text-center">Ativo</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber/5">
                @forelse($affiliates as $aff)
                    <tr class="hover:bg-amber/5">
                        <td class="px-4 py-3 font-mono text-amber">{{ $aff->code }}</td>
                        <td class="px-4 py-3">{{ $aff->user?->email ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">{{ $aff->commission_rate }}%</td>
                        <td class="px-4 py-3 text-right">{{ $aff->referrals_count }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block w-2 h-2 rounded-full {{ $aff->is_active ? 'bg-emerald-400' : 'bg-ash' }}"></span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-ash">Sem afiliados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $affiliates->links() }}
    </div>
@endsection
