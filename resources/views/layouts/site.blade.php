@php
    $p = config('portfolio');
    $title = trim($__env->yieldContent('title')) ?: $p['name'].' · '.$p['role'];
    $description = trim($__env->yieldContent('description')) ?: $p['headline'];
    $links = ['sobre' => __('Sobre'), 'projetos' => __('Projetos'), 'habilidades' => __('Habilidades'), 'contato' => __('Contato')];

    // Idioma atual e a mesma página no outro idioma.
    $english = app()->getLocale() === 'en';
    $prefix = $english ? 'en.' : '';
    $page = preg_replace('/^en\./', '', Route::currentRouteName() ?? 'home');
    $urls = ['pt-BR' => route($page), 'en' => route('en.'.$page)];
@endphp
<!DOCTYPE html>
<html lang="{{ $english ? 'en' : 'pt-BR' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ $english ? 'en_US' : 'pt_BR' }}">
    @foreach ($urls as $lang => $url)
        <link rel="alternate" hreflang="{{ $lang }}" href="{{ $url }}">
    @endforeach
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ asset('img/og.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <script nonce="{{ Vite::cspNonce() }}">
        // Aplica o tema antes da primeira pintura, para a tela não piscar.
        document.documentElement.classList.add('js');
        try {
            const saved = localStorage.getItem('theme');
            const light = saved ? saved === 'light' : matchMedia('(prefers-color-scheme: light)').matches;
            document.documentElement.classList.toggle('light', light);
        } catch {}
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-ink font-sans text-paper antialiased">
    <a href="#conteudo" class="sr-only z-50 rounded-lg bg-accent px-4 py-2 font-semibold text-[#0e1116] focus:not-sr-only focus:fixed focus:top-3 focus:left-3">{{ __('Pular para o conteúdo') }}</a>

    <header id="navbar" class="navbar fixed inset-x-0 top-0 z-40 border-b border-line bg-ink/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-5 py-3">
            <a href="{{ route($prefix.'home') }}" class="font-mono text-lg font-semibold text-highlight" aria-label="{{ __('Página inicial') }}">&lt;JP /&gt;</a>
            <div class="flex items-center gap-2 md:order-3">
                <a href="{{ $urls[$english ? 'pt-BR' : 'en'] }}" class="btn btn-ghost px-3 py-2 text-sm" lang="{{ $english ? 'pt-BR' : 'en' }}" hreflang="{{ $english ? 'pt-BR' : 'en' }}" aria-label="{{ $english ? 'PT: ver em português' : 'EN: view in English' }}">{{ $english ? 'PT' : 'EN' }}</a>
                <button type="button" id="theme-toggle" class="btn btn-ghost px-3 py-2 text-sm" data-light="{{ __('Escuro') }}" data-dark="{{ __('Claro') }}">{{ __('Tema') }}</button>
                <button type="button" id="menu-toggle" class="btn btn-ghost px-3 py-2 text-sm md:hidden" aria-controls="menu" aria-expanded="false">☰<span class="sr-only"> Menu</span></button>
            </div>
            <nav id="menu" aria-label="{{ __('Principal') }}" class="menu w-full md:order-2 md:w-auto">
                <ul class="flex flex-col gap-1 md:flex-row md:gap-6">
                    @foreach ($links as $id => $label)
                        <li><a href="{{ route($prefix.'home') }}#{{ $id }}" data-section="{{ $id }}" class="nav-link block py-2 text-sm text-muted hover:text-paper">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </header>

    <main id="conteudo">
        @yield('content')
    </main>

    <footer class="border-t-4 border-accent bg-[#05070a] text-[#e9e6df]">
        <div class="mx-auto max-w-6xl px-5 pt-14 pb-8">
            <div class="flex flex-wrap items-center justify-between gap-4 text-sm">
                <ul class="flex flex-wrap gap-5">
                    <li><a href="mailto:{{ $p['email'] }}" class="break-all hover:underline">{{ $p['email'] }}</a></li>
                    <li><a href="{{ $p['linkedin'] }}" target="_blank" rel="noopener" class="hover:underline">LinkedIn</a></li>
                    <li><a href="{{ $p['github'] }}" target="_blank" rel="noopener" class="hover:underline">GitHub</a></li>
                </ul>
                <ul class="flex flex-wrap gap-5 text-[#9aa3b2]">
                    <li><a href="{{ route($prefix.'privacy') }}" class="hover:underline">{{ __('Política de Privacidade') }}</a></li>
                    <li><a href="{{ route($prefix.'cookies') }}" class="hover:underline">{{ __('Política de Cookies') }}</a></li>
                    <li><a href="{{ route($prefix.'terms') }}" class="hover:underline">{{ __('Termos de Uso') }}</a></li>
                </ul>
            </div>
            <p class="mt-10 text-[clamp(2.5rem,10vw,7.5rem)] leading-none font-semibold tracking-tight" aria-hidden="true">João Pedro<span class="text-[#f2a93b]">.</span></p>
            <p class="mt-6 text-sm text-[#9aa3b2]">© {{ date('Y') }} {{ $p['name'] }} · {{ __('Feito com Laravel e Vue.js') }}</p>
        </div>
    </footer>
</body>
</html>
