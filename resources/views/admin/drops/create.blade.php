@extends('admin.layout')

@section('title', 'Novo Drop')

@section('content')
    <h1 class="text-2xl font-serif font-bold text-bone mb-6">Novo Drop</h1>

    <div class="bg-void-light border border-amber/10 rounded p-6 max-w-xl">
        <form action="{{ route('admin.drops.store') }}" method="POST">
            @csrf
            @include('admin.drops.form')
            <div class="mt-6">
                <button type="submit" class="bg-amber text-void px-6 py-2 rounded text-sm font-medium hover:bg-amber-light transition">
                    Criar Drop
                </button>
            </div>
        </form>
    </div>
@endsection
