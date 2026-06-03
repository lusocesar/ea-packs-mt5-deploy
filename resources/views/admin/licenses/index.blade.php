@extends('admin.layout')

@section('title', 'Licenças')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-serif font-bold text-bone">Licenças</h1>
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Pesquisar..." class="bg-void border border-amber/20 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-amber">
            <button type="submit" class="bg-amber/20 text-amber px-3 py-1.5 rounded text-sm hover:bg-amber/30 transition">Pesquisar</button>
        </form>
    </div>

    <div class="bg-void-light border border-amber/10 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-void/50 text-ash text-xs uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Chave</th>
                    <th class="px-4 py-3 text-left">Cliente</th>
                    <th class="px-4 py-3 text-left">Produto</th>
                    <th class="px-4 py-3 text-center">Ativa</th>
                    <th class="px-4 py-3 text-left">Expira</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber/5">
                @forelse($licenses as $license)
                    <tr class="hover:bg-amber/5">
                        <td class="px-4 py-3 font-mono text-ash">{{ Str::limit($license->license_key, 20) }}</td>
                        <td class="px-4 py-3">{{ $license->user?->email ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $license->product?->name_pt ?? '—' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block w-2 h-2 rounded-full {{ $license->is_active ? 'bg-emerald-400' : 'bg-blood' }}"></span>
                        </td>
                        <td class="px-4 py-3 text-ash">{{ $license->expires_at?->format('d/m/Y') ?? 'Nunca' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.licenses.show', $license) }}" class="text-amber hover:underline text-xs">Detalhes</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-ash">Sem licenças.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $licenses->links() }}
    </div>
@endsection
