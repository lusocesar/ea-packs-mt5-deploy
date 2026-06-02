@extends('admin.layout')

@section('title', 'Produtos')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-serif font-bold text-bone">Produtos</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-amber text-void px-4 py-2 rounded text-sm font-medium hover:bg-amber-light transition">
            + Novo Produto
        </a>
    </div>

    <div class="bg-void-light border border-amber/10 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-void/50 text-ash text-xs uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Slug</th>
                    <th class="px-4 py-3 text-left">Nome</th>
                    <th class="px-4 py-3 text-right">Preço</th>
                    <th class="px-4 py-3 text-center">Pedidos</th>
                    <th class="px-4 py-3 text-center">Ativo</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber/5">
                @forelse($products as $product)
                    <tr class="hover:bg-amber/5">
                        <td class="px-4 py-3 font-mono text-ash">{{ $product->slug }}</td>
                        <td class="px-4 py-3">{{ $product->name_pt }}</td>
                        <td class="px-4 py-3 text-right">€{{ number_format($product->price_cents / 100, 2) }}</td>
                        <td class="px-4 py-3 text-center">{{ $product->orders_count }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block w-2 h-2 rounded-full {{ $product->is_active ? 'bg-emerald-400' : 'bg-ash' }}"></span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-amber hover:underline text-xs">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-ash">Sem produtos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
@endsection
