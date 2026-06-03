<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0a0a0f">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="EApacksMT5">
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="icon" type="image/svg+xml" href="/icon.svg">
    <title>@yield('title', 'EApacksMT5')</title>
    <meta name="description" content="@yield('meta_description', 'Bots profissionais para MetaTrader 5. Licenças vitalícias, alta taxa de acerto.')">
    <meta property="og:title" content="@yield('title', 'EApacksMT5')">
    <meta property="og:description" content="@yield('meta_description', 'Bots profissionais para MetaTrader 5.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|playfair-display:400,700,900,400i|jetbrains-mono:400,500,700&display=swap" rel="stylesheet" />
    @if(in_array(app()->getLocale(), ['ar', 'ru']))
    <link href="https://fonts.bunny.net/css?family=noto-sans-arabic:400,500,600,700&display=swap" rel="stylesheet" />
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-void text-bone topo-bg min-h-screen">

    <!-- Progress Bar -->
    <div class="fixed top-0 left-0 right-0 z-50 progress-bar" id="scrollProgress"></div>

    <!-- Navigation -->
    <nav class="nav-glass fixed w-full top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="flex items-center gap-2">
                        <span class="text-amber font-serif text-2xl font-bold tracking-tight">EA</span>
                        <span class="text-bone font-mono text-xs tracking-[0.3em] uppercase">PacksMT5</span>
                    </a>
                </div>
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('products', ['locale' => app()->getLocale()]) }}" class="text-ash-light hover:text-amber text-sm font-medium tracking-wide uppercase transition">{{ __('Arsenal') }}</a>
                    @guest
                    <a href="{{ route('tutoriais', ['locale' => app()->getLocale()]) }}" class="text-ash-light hover:text-amber text-sm font-medium tracking-wide uppercase transition">{{ __('Academia') }}</a>
                    <a href="{{ route('faq', ['locale' => app()->getLocale()]) }}" class="text-ash-light hover:text-amber text-sm font-medium tracking-wide uppercase transition">{{ __('Manual Tático') }}</a>
                    @endguest

                    <!-- Language Switcher -->
                    <div class="relative" id="lang-switcher">
                        @php
                            $localeConfig = [
                                'ar' => ['flag' => '🇦🇪', 'name' => 'العربية', 'native' => 'العربية'],
                                'en' => ['flag' => '🇬🇧', 'name' => 'English', 'native' => 'English'],
                                'es' => ['flag' => '🇪🇸', 'name' => 'Español', 'native' => 'Español'],
                                'ja' => ['flag' => '🇯🇵', 'name' => '日本語', 'native' => '日本語'],
                                'pt' => ['flag' => '🇵🇹', 'name' => 'Português', 'native' => 'Português'],
                                'pt-BR' => ['flag' => '🇧🇷', 'name' => 'Português (Brasil)', 'native' => 'Português'],
                                'ru' => ['flag' => '🇷🇺', 'name' => 'Русский', 'native' => 'Русский'],
                                'tr' => ['flag' => '🇹🇷', 'name' => 'Türkçe', 'native' => 'Türkçe'],
                                'zh' => ['flag' => '🇨🇳', 'name' => '简体中文', 'native' => '简体中文'],
                                'zh-HK' => ['flag' => '🇭🇰', 'name' => '繁體中文', 'native' => '繁體中文'],
                            ];
                            $currentLocale = app()->getLocale();
                            $currentConfig = $localeConfig[$currentLocale] ?? $localeConfig['pt'];
                        @endphp
                        <button id="lang-btn" class="text-ash-light hover:text-amber font-mono text-xs tracking-wider transition flex items-center gap-2" aria-haspopup="listbox" aria-expanded="false" aria-controls="lang-menu">
                            <span class="text-base" aria-hidden="true">{{ $currentConfig['flag'] }}</span>
                            <span>{{ $currentConfig['native'] }}</span>
                            <svg id="lang-arrow" class="w-3 h-3 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="lang-menu" class="hidden absolute right-0 mt-3 w-52 bg-void-light border border-amber/10 rounded shadow-2xl py-1 z-50" role="listbox" aria-hidden="true">
                            @foreach($localeConfig as $code => $config)
                                @if($code !== $currentLocale)
                                    @php
                                        $path = substr(request()->path(), strlen($currentLocale));
                                        $path = ltrim($path, '/');
                                    @endphp
                                    <a href="{{ url('/' . $code . '/' . $path) }}" role="option" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-amber/5 hover:text-amber transition">
                                        <span class="text-base" aria-hidden="true">{{ $config['flag'] }}</span>
                                        <span>{{ $config['native'] }}</span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    @auth
                        <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}" class="text-ash-light hover:text-amber text-sm font-medium transition">{{ __('Central de Comando') }}</a>
                        <a href="{{ route('library', ['locale' => app()->getLocale()]) }}" class="text-ash-light hover:text-amber text-sm font-medium transition">{{ __('Biblioteca') }}</a>
                        <div class="relative" id="user-dropdown">
                            <button id="user-btn" class="text-ash-light hover:text-amber text-sm font-medium transition flex items-center gap-1" aria-haspopup="menu" aria-expanded="false" aria-controls="user-menu">
                                {{ Auth::user()->name }}
                                <svg id="user-arrow" class="w-3 h-3 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div id="user-menu" class="hidden absolute right-0 mt-2 w-48 bg-void-light border border-amber/10 rounded shadow-2xl py-1 z-50" role="menu" aria-hidden="true">
                                <a href="{{ route('profile.edit', ['locale' => app()->getLocale()]) }}" role="menuitem" class="block px-4 py-2 text-sm text-ash-light hover:text-amber hover:bg-amber/5 transition">{{ __('Definições') }}</a>
                                <a href="{{ route('affiliate.dashboard', ['locale' => app()->getLocale()]) }}" role="menuitem" class="block px-4 py-2 text-sm text-ash-light hover:text-amber hover:bg-amber/5 transition">{{ __('Afiliado') }}</a>
                                @if(Auth::user()->is_admin)
                                    <a href="{{ route('admin.dashboard') }}" role="menuitem" class="block px-4 py-2 text-sm text-amber hover:text-amber-light hover:bg-amber/5 transition font-medium">Admin</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" class="block" role="none">
                                    @csrf
                                    <button type="submit" role="menuitem" class="w-full text-left px-4 py-2 text-sm text-ash-light hover:text-blood hover:bg-blood/5 transition">{{ __('Sair') }}</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-amber text-sm font-medium tracking-wide uppercase transition hover:text-amber-light">{{ __('Entrar') }}</a>
                    @endauth
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="text-ash-light hover:text-amber">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-void-light border-t border-amber/10" aria-hidden="true">
            <div class="px-4 py-3 space-y-2">
                <a href="{{ route('products', ['locale' => app()->getLocale()]) }}" class="block text-ash-light hover:text-amber text-sm uppercase tracking-wide">{{ __('Arsenal') }}</a>
                @guest
                <a href="{{ route('tutoriais', ['locale' => app()->getLocale()]) }}" class="block text-ash-light hover:text-amber text-sm uppercase tracking-wide">{{ __('Academia') }}</a>
                <a href="{{ route('faq', ['locale' => app()->getLocale()]) }}" class="block text-ash-light hover:text-amber text-sm uppercase tracking-wide">{{ __('Manual Tático') }}</a>
                @endguest
                <!-- Mobile language switcher -->
                <div class="pt-2 border-t border-amber/10 mt-2">
                    <span class="text-ash-dark text-xs font-mono uppercase tracking-wider block mb-2">{{ __('Idioma') }}</span>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($localeConfig as $code => $config)
                            @if($code !== $currentLocale)
                                @php
                                    $path = substr(request()->path(), strlen($currentLocale));
                                    $path = ltrim($path, '/');
                                @endphp
                                <a href="{{ url('/' . $code . '/' . $path) }}" class="flex items-center gap-2 px-3 py-2 text-xs text-ash-light hover:text-amber hover:bg-amber/5 rounded transition">
                                    <span class="text-base">{{ $config['flag'] }}</span>
                                    <span>{{ $config['native'] }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
                @auth
                    <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}" class="block text-ash-light hover:text-amber text-sm">{{ __('Central de Comando') }}</a>
                    <a href="{{ route('library', ['locale' => app()->getLocale()]) }}" class="block text-ash-light hover:text-amber text-sm">{{ __('Biblioteca') }}</a>
                    <a href="{{ route('profile.edit', ['locale' => app()->getLocale()]) }}" class="block text-ash-light hover:text-amber text-sm">{{ __('Definições') }}</a>
                    @if(Auth::user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="block text-amber hover:text-amber-light text-sm font-medium">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="block">
                        @csrf
                        <button type="submit" class="text-ash-light hover:text-blood text-sm">{{ __('Sair') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block text-amber text-sm">{{ __('Entrar') }}</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Skip to content link -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:bg-amber focus:text-void focus:px-4 focus:py-2 focus:rounded focus:font-bold focus:text-sm">{{ __('Saltar para conteúdo') }}</a>

    <main id="main-content" class="pt-16 pb-24 md:pb-0">
        <!-- Flash Messages -->
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="bg-green-900/20 border border-green-500/30 text-green-300 px-4 py-3 rounded corner-cut" role="alert" aria-live="polite">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if (session('warning'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="bg-amber-900/20 border border-amber-500/30 text-amber-300 px-4 py-3 rounded corner-cut flex items-start gap-3" role="alert" aria-live="polite">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>{{ session('warning') }}</span>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="bg-blood/20 border border-blood/30 text-blood px-4 py-3 rounded corner-cut" role="alert" aria-live="assertive">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="border-t border-amber/10 mt-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-amber font-serif text-xl font-bold">EA</span>
                        <span class="text-bone font-mono text-xs tracking-[0.3em] uppercase">PacksMT5</span>
                    </div>
                    <p class="text-ash text-sm leading-relaxed">{{ __('Ferramentas de precisão para traders que entendem que o mercado não perdoa os despreparados.') }}</p>
                </div>
                <div>
                    <h4 class="font-mono text-xs tracking-[0.2em] uppercase text-amber mb-4">{{ __('Mapa de Batalha') }}</h4>
                    <div class="space-y-2">
                        <a href="{{ route('products', ['locale' => app()->getLocale()]) }}" class="block text-ash text-sm hover:text-amber transition">{{ __('Arsenal') }}</a>
                        <a href="{{ route('faq', ['locale' => app()->getLocale()]) }}" class="block text-ash text-sm hover:text-amber transition">{{ __('Manual Tático') }}</a>
                    </div>
                </div>
                <div>
                    <h4 class="font-mono text-xs tracking-[0.2em] uppercase text-amber mb-4">{{ __('Inteligência') }}</h4>
                    <p class="text-ash text-xs leading-relaxed mb-4">
                        {{ __('Esta não é uma oferta de investimento. Os resultados passados não garantem resultados futuros. O trading envolve risco significativo de perda.') }}
                    </p>
                    <p class="text-ash text-xs">
                        <a href="mailto:suporte@eapacksmt5.com" class="text-amber hover:underline">suporte@eapacksmt5.com</a>
                    </p>
                </div>
                <div>
                    <h4 class="font-mono text-xs tracking-[0.2em] uppercase text-amber mb-4">{{ __('Legal') }}</h4>
                    <div class="space-y-2">
                        <a href="{{ route('terms', ['locale' => app()->getLocale()]) }}" class="block text-ash text-xs hover:text-amber transition">{{ __('Termos de Serviço') }}</a>
                        <a href="{{ route('privacy', ['locale' => app()->getLocale()]) }}" class="block text-ash text-xs hover:text-amber transition">{{ __('Privacidade') }}</a>
                        <a href="{{ route('appeal', ['locale' => app()->getLocale()]) }}" class="block text-ash text-xs hover:text-amber transition">{{ __('Appeal') }}</a>
                        <a href="{{ route('refund', ['locale' => app()->getLocale()]) }}" class="block text-ash text-xs hover:text-amber transition">{{ __('Reembolso') }}</a>
                        <a href="{{ route('cookies', ['locale' => app()->getLocale()]) }}" class="block text-ash text-xs hover:text-amber transition">{{ __('Cookies') }}</a>
                    </div>
                </div>
            </div>
            <div class="section-divider mb-6"></div>
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-ash-dark text-xs font-mono">&copy; {{ date('Y') }} EApacksMT5.com {{ __('Todos os direitos reservados.') }}</p>
                <div class="flex items-center gap-4">
                    <span class="badge-amber px-2 py-1 rounded">{{ __('ESMA Compliant') }}</span>
                    <span class="badge-blood px-2 py-1 rounded">{{ __('Alto Risco') }}</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bottom Navigation (mobile only) -->
    <nav id="bottom-nav" class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-void-light/95 backdrop-blur-md border-t border-amber/10 safe-area-pb transition-transform duration-300">
        <div class="flex justify-around items-center h-16">
            <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="flex flex-col items-center gap-0.5 text-ash-light hover:text-amber transition min-w-[64px] py-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span class="text-xs font-medium">{{ __('Início') }}</span>
            </a>
            <a href="{{ route('products', ['locale' => app()->getLocale()]) }}" class="flex flex-col items-center gap-0.5 text-ash-light hover:text-amber transition min-w-[64px] py-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span class="text-xs font-medium">{{ __('Arsenal') }}</span>
            </a>
            @guest
            <a href="{{ route('tutoriais', ['locale' => app()->getLocale()]) }}" class="flex flex-col items-center gap-0.5 text-ash-light hover:text-amber transition min-w-[64px] py-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-xs font-medium">{{ __('Academia') }}</span>
            </a>
            @endguest
            @auth
                <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}" class="flex flex-col items-center gap-0.5 text-ash-light hover:text-amber transition min-w-[64px] py-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span class="text-xs font-medium">{{ __('Conta') }}</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="flex flex-col items-center gap-0.5 text-ash-light hover:text-amber transition min-w-[64px] py-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span class="text-xs font-medium">{{ __('Entrar') }}</span>
                </a>
            @endauth
        </div>
    </nav>

    <script>
        // Scroll progress bar
        window.addEventListener('scroll', function() {
            const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
            const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (scrollTop / scrollHeight) * 100;
            document.getElementById('scrollProgress').style.width = scrolled + '%';
        });
    </script>
    <script src="{{ asset('js/pwa.js') }}"></script>

    <!-- Cookie Banner -->
    <div id="cookie-banner" class="fixed bottom-0 left-0 right-0 z-[60] bg-void-light/95 backdrop-blur-md border-t border-amber/20 p-4 md:p-6 transform translate-y-full transition-transform duration-500" style="display: none;">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-ash text-sm flex-1">
                <p>{{ __('Utilizamos cookies necessários para o funcionamento do site e cookies analíticos para melhorar a experiência. Consulta a nossa') }} <a href="{{ route('cookies', ['locale' => app()->getLocale()]) }}" class="text-amber hover:underline">{{ __('Política de Cookies') }}</a>.</p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <button id="cookie-reject" class="text-ash text-xs hover:text-bone transition px-4 py-2 border border-amber/30 rounded">{{ __('Rejeitar') }}</button>
                <button id="cookie-accept" class="btn-amber text-xs px-6 py-2 rounded">{{ __('Aceitar') }}</button>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const banner = document.getElementById('cookie-banner');
            const accepted = localStorage.getItem('cookie_consent');
            if (!accepted) {
                banner.style.display = 'block';
                setTimeout(() => banner.classList.remove('translate-y-full'), 100);
            }
            document.getElementById('cookie-accept').addEventListener('click', function() {
                localStorage.setItem('cookie_consent', 'accepted');
                banner.classList.add('translate-y-full');
                setTimeout(() => banner.style.display = 'none', 500);
            });
            document.getElementById('cookie-reject').addEventListener('click', function() {
                localStorage.setItem('cookie_consent', 'rejected');
                banner.classList.add('translate-y-full');
                setTimeout(() => banner.style.display = 'none', 500);
            });
        })();

        // Language switcher toggle
        (function() {
            const btn = document.getElementById('lang-btn');
            const menu = document.getElementById('lang-menu');
            const arrow = document.getElementById('lang-arrow');
            if (!btn || !menu) return;

            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const isHidden = menu.classList.contains('hidden');
                if (isHidden) {
                    menu.classList.remove('hidden');
                    arrow.style.transform = 'rotate(180deg)';
                } else {
                    menu.classList.add('hidden');
                    arrow.style.transform = 'rotate(0deg)';
                }
            });

            document.addEventListener('click', function(e) {
                if (!menu.contains(e.target) && e.target !== btn) {
                    menu.classList.add('hidden');
                    arrow.style.transform = 'rotate(0deg)';
                }
            });
        })();

        // User dropdown toggle
        (function() {
            const btn = document.getElementById('user-btn');
            const menu = document.getElementById('user-menu');
            const arrow = document.getElementById('user-arrow');
            if (!btn || !menu) return;

            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const isHidden = menu.classList.contains('hidden');
                if (isHidden) {
                    menu.classList.remove('hidden');
                    if (arrow) arrow.style.transform = 'rotate(180deg)';
                } else {
                    menu.classList.add('hidden');
                    if (arrow) arrow.style.transform = 'rotate(0deg)';
                }
            });

            document.addEventListener('click', function(e) {
                if (!menu.contains(e.target) && e.target !== btn) {
                    menu.classList.add('hidden');
                    if (arrow) arrow.style.transform = 'rotate(0deg)';
                }
            });
        })();
    </script>
</body>
</html>
