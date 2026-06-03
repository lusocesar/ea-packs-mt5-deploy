@extends('admin.layout')

@section('title', 'Editar Produto')

@section('content')
    <h1 class="text-2xl font-serif font-bold text-bone mb-6">Editar Produto</h1>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" class="max-w-2xl space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-mono text-ash uppercase mb-1">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" required class="w-full bg-void border border-amber/20 rounded px-3 py-2 text-sm focus:outline-none focus:border-amber">
            @error('slug')<p class="text-blood text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-mono text-ash uppercase mb-1">Nome (PT)</label>
                <input type="text" name="name_pt" value="{{ old('name_pt', $product->name_pt) }}" required class="w-full bg-void border border-amber/20 rounded px-3 py-2 text-sm focus:outline-none focus:border-amber">
            </div>
            <div>
                <label class="block text-xs font-mono text-ash uppercase mb-1">Nome (EN)</label>
                <input type="text" name="name_en" value="{{ old('name_en', $product->name_en) }}" class="w-full bg-void border border-amber/20 rounded px-3 py-2 text-sm focus:outline-none focus:border-amber">
            </div>
            <div>
                <label class="block text-xs font-mono text-ash uppercase mb-1">Nome (ES)</label>
                <input type="text" name="name_es" value="{{ old('name_es', $product->name_es) }}" class="w-full bg-void border border-amber/20 rounded px-3 py-2 text-sm focus:outline-none focus:border-amber">
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-mono text-ash uppercase mb-1">Descrição (PT)</label>
                <textarea name="description_pt" rows="3" class="w-full bg-void border border-amber/20 rounded px-3 py-2 text-sm focus:outline-none focus:border-amber">{{ old('description_pt', $product->description_pt) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-mono text-ash uppercase mb-1">Descrição (EN)</label>
                <textarea name="description_en" rows="3" class="w-full bg-void border border-amber/20 rounded px-3 py-2 text-sm focus:outline-none focus:border-amber">{{ old('description_en', $product->description_en) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-mono text-ash uppercase mb-1">Descrição (ES)</label>
                <textarea name="description_es" rows="3" class="w-full bg-void border border-amber/20 rounded px-3 py-2 text-sm focus:outline-none focus:border-amber">{{ old('description_es', $product->description_es) }}</textarea>
            </div>
        </div>

        <div>
            <label class="block text-xs font-mono text-ash uppercase mb-1">Preço (cents)</label>
            <input type="number" name="price_cents" value="{{ old('price_cents', $product->price_cents) }}" required min="0" class="w-full bg-void border border-amber/20 rounded px-3 py-2 text-sm focus:outline-none focus:border-amber">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded border-amber/20 bg-void">
            <label for="is_active" class="text-sm text-ash">Ativo</label>
        </div>

        <div class="pt-4 flex items-center justify-between">
            <div>
                <button type="submit" class="bg-amber text-void px-6 py-2 rounded text-sm font-medium hover:bg-amber-light transition">Atualizar</button>
                <a href="{{ route('admin.products.index') }}" class="ml-3 text-ash hover:text-bone text-sm">Cancelar</a>
            </div>
            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Eliminar este produto?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-blood hover:text-red-400 text-sm">Eliminar</button>
            </form>
        </div>
    </form>
@endsection
