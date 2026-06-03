@extends('admin.layout')

@section('title', 'Drops')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-serif font-bold text-bone">Drops de Combate</h1>
        <a href="{{ route('admin.drops.create') }}" class="bg-amber text-void px-4 py-2 rounded text-sm font-medium hover:bg-amber-light transition">
            + Novo Drop
        </a>
    </div>

    <div class="bg-void-light border border-amber/10 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-void/50 text-ash text-xs uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Nome</th>
                    <th class="px-4 py-3 text-left">Data</th>
                    <th class="px-4 py-3 text-center">Ficheiro</th>
                    <th class="px-4 py-3 text-center">Ativo</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber/5">
                @forelse($drops as $drop)
                    <tr class="hover:bg-amber/5">
                        <td class="px-4 py-3">{{ $drop->name }}</td>
                        <td class="px-4 py-3">{{ $drop->drop_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($drop->file_path)
                                <span class="text-emerald-400 text-xs">Sim</span>
                            @else
                                <span class="text-ash text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block w-2 h-2 rounded-full {{ $drop->is_active ? 'bg-emerald-400' : 'bg-ash' }}"></span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.drops.edit', $drop) }}" class="text-amber hover:underline text-xs">Editar</a>
                            <form action="{{ route('admin.drops.destroy', $drop) }}" method="POST" class="inline ml-3" onsubmit="return confirm('Eliminar este drop?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-blood hover:underline text-xs">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-ash">Sem drops.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $drops->links() }}
    </div>
@endsection
