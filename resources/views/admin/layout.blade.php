<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | EApacksMT5</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-void text-bone min-h-screen">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="w-64 bg-void-light border-r border-amber/10 hidden lg:block">
            <div class="p-6">
                <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="flex items-center gap-2">
                    <span class="text-amber font-serif text-xl font-bold">EA</span>
                    <span class="text-bone font-mono text-xs tracking-[0.2em] uppercase">Admin</span>
                </a>
            </div>
            <nav class="px-4 pb-6 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-amber/20 text-amber' : 'text-ash-light hover:text-bone hover:bg-amber/10' }} transition">
                    Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.products.*') ? 'bg-amber/20 text-amber' : 'text-ash-light hover:text-bone hover:bg-amber/10' }} transition">
                    Produtos
                </a>
                <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.orders.*') ? 'bg-amber/20 text-amber' : 'text-ash-light hover:text-bone hover:bg-amber/10' }} transition">
                    Pedidos
                </a>
                <a href="{{ route('admin.licenses.index') }}" class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.licenses.*') ? 'bg-amber/20 text-amber' : 'text-ash-light hover:text-bone hover:bg-amber/10' }} transition">
                    Licenças
                </a>
                <a href="{{ route('admin.drops.index') }}" class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.drops.*') ? 'bg-amber/20 text-amber' : 'text-ash-light hover:text-bone hover:bg-amber/10' }} transition">
                    Drops
                </a>
                <a href="{{ route('admin.affiliates.index') }}" class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.affiliates.*') ? 'bg-amber/20 text-amber' : 'text-ash-light hover:text-bone hover:bg-amber/10' }} transition">
                    Afiliados
                </a>
                <a href="{{ route('admin.blacklist.index') }}" class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.blacklist.*') ? 'bg-amber/20 text-amber' : 'text-ash-light hover:text-bone hover:bg-amber/10' }} transition">
                    Blacklist
                </a>
            </nav>
        </aside>

        {{-- Mobile header --}}
        <div class="lg:hidden fixed top-0 left-0 right-0 z-40 bg-void-light border-b border-amber/10 px-4 py-3 flex items-center justify-between">
            <span class="text-amber font-serif text-lg font-bold">EA Admin</span>
            <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="text-ash-light">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
        <div id="mobile-menu" class="hidden lg:hidden fixed top-12 left-0 right-0 z-30 bg-void-light border-b border-amber/10 p-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded text-sm text-ash-light">Dashboard</a>
            <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded text-sm text-ash-light">Produtos</a>
            <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 rounded text-sm text-ash-light">Pedidos</a>
            <a href="{{ route('admin.licenses.index') }}" class="block px-3 py-2 rounded text-sm text-ash-light">Licenças</a>
            <a href="{{ route('admin.drops.index') }}" class="block px-3 py-2 rounded text-sm text-ash-light">Drops</a>
            <a href="{{ route('admin.affiliates.index') }}" class="block px-3 py-2 rounded text-sm text-ash-light">Afiliados</a>
            <a href="{{ route('admin.blacklist.index') }}" class="block px-3 py-2 rounded text-sm text-ash-light">Blacklist</a>
        </div>

        {{-- Main content --}}
        <main class="flex-1 pt-16 lg:pt-0">
            <div class="p-6 lg:p-8">
                @if(session('success'))
                    <div class="mb-6 bg-emerald-900/30 border border-emerald-500/30 text-emerald-300 px-4 py-3 rounded" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
