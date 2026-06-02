<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a0a0f">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('EApacksMT5') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|playfair-display:400,700,900,400i|jetbrains-mono:400,500,700&display=swap" rel="stylesheet" />
    @if(in_array(app()->getLocale(), ['ar', 'ru']))
    <link href="https://fonts.bunny.net/css?family=noto-sans-arabic:400,500,600,700&display=swap" rel="stylesheet" />
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-void text-bone min-h-screen topo-bg">

    <!-- Logo topo -->
    <div class="fixed top-0 left-0 right-0 z-40 nav-glass">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="flex items-center gap-2">
                    <span class="text-amber font-serif text-2xl font-bold tracking-tight">EA</span>
                    <span class="text-bone font-mono text-xs tracking-[0.3em] uppercase">PacksMT5</span>
                </a>
                <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="text-ash-light hover:text-amber text-sm font-medium transition">
                    ← {{ __('Voltar ao Quartel') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Main -->
    <div class="min-h-screen flex flex-col justify-center items-center pt-20 pb-8 px-4">
        <div class="w-full max-w-md">
            <!-- Flash Messages -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-900/20 border border-green-500/30 text-green-300 text-sm rounded corner-cut">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('warning'))
                <div class="mb-6 p-4 bg-amber-900/20 border border-amber-500/30 text-amber-300 text-sm rounded corner-cut flex items-start gap-3">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 p-4 bg-blood/20 border border-blood/30 text-blood text-sm rounded corner-cut">
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>

    <!-- Footer minimal -->
    <div class="py-6 text-center">
        <p class="text-ash-dark text-xs font-mono max-w-md mx-auto px-4">{{ __('Ferramentas de precisão para traders que entendem que o mercado não perdoa os despreparados.') }}</p>
    </div>

</body>
</html>
