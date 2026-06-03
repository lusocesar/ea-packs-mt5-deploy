@extends('admin.layout')

@section('title', 'Editar Drop')

@section('content')
    <h1 class="text-2xl font-serif font-bold text-bone mb-6">Editar Drop</h1>

    <div class="bg-void-light border border-amber/10 rounded p-6 max-w-xl">
        <form action="{{ route('admin.drops.update', $drop) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.drops.form')
            <div class="mt-6">
                <button type="submit" class="bg-amber text-void px-6 py-2 rounded text-sm font-medium hover:bg-amber-light transition">
                    Guardar Alterações
                </button>
            </div>
        </form>
    </div>
@endsection
