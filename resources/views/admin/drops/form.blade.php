@if($errors->any())
    <div class="bg-blood/10 border border-blood/20 text-blood px-4 py-3 rounded mb-4 text-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-4">
    <div>
        <label class="block text-ash text-sm mb-1">Nome do Drop</label>
        <input type="text" name="name" value="{{ old('name', $drop->name ?? '') }}" class="w-full bg-void border border-amber/20 rounded px-3 py-2 text-sm text-bone focus:outline-none focus:border-amber" required>
    </div>

    <div>
        <label class="block text-ash text-sm mb-1">Descrição</label>
        <textarea name="description" rows="3" class="w-full bg-void border border-amber/20 rounded px-3 py-2 text-sm text-bone focus:outline-none focus:border-amber">{{ old('description', $drop->description ?? '') }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-ash text-sm mb-1">Data do Drop</label>
            <input type="date" name="drop_date" value="{{ old('drop_date', isset($drop) && $drop->drop_date ? $drop->drop_date->format('Y-m-d') : '') }}" class="w-full bg-void border border-amber/20 rounded px-3 py-2 text-sm text-bone focus:outline-none focus:border-amber" required>
        </div>

        <div>
            <label class="block text-ash text-sm mb-1">Caminho do Ficheiro</label>
            <input type="text" name="file_path" value="{{ old('file_path', $drop->file_path ?? '') }}" placeholder="drops/nome.zip" class="w-full bg-void border border-amber/20 rounded px-3 py-2 text-sm text-bone focus:outline-none focus:border-amber">
            <p class="text-ash text-xs mt-1">Ex: drops/combate-janeiro.zip</p>
        </div>
    </div>

    <div class="flex items-center space-x-2">
        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $drop->is_active ?? true) ? 'checked' : '' }} class="bg-void border border-amber/20 rounded">
        <label for="is_active" class="text-sm text-bone">Ativo</label>
    </div>
</div>
