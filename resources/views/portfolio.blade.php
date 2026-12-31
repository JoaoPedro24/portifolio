@extends('layouts.site')

@php $p = config('portfolio'); @endphp

@push('head')
    @php
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Person',
                    'name' => $p['name'],
                    'jobTitle' => $p['role'],
                    'description' => $p['headline'],
                    'url' => url('/'),
                    'email' => 'mailto:'.$p['email'],
                    'sameAs' => [$p['github'], $p['linkedin']],
                    'alumniOf' => $p['education']['school'],
                    'knowsAbout' => ['PHP', 'Laravel', 'MySQL', 'Vue.js', 'Nuxt'],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
    <div class="grid-texture">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 pt-32 pb-16 lg:grid-cols-[1.15fr_1fr]">
            <div>
                <h1 class="text-4xl leading-tight font-semibold sm:text-6xl">{{ $p['name'] }}</h1>
                <p class="mt-3 text-2xl font-semibold text-highlight">{{ $p['role'] }}</p>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-muted">{{ $p['summary'] }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#contato" class="btn btn-primary">{{ __('Fale comigo') }}</a>
                    <a href="#projetos" class="btn btn-ghost">{{ __('Ver projetos') }}</a>
                </div>
            </div>
            <figure class="min-w-0 overflow-hidden rounded-xl border border-line bg-panel shadow-2xl shadow-black/20" aria-label="{{ __('Exemplo de código com o resumo do perfil') }}">
                <figcaption class="flex items-center gap-2 border-b border-line px-4 py-3 font-mono text-xs text-muted">
                    <span class="size-3 rounded-full bg-red-400"></span><span class="size-3 rounded-full bg-amber-400"></span><span class="size-3 rounded-full bg-emerald-400"></span>
                    <span class="ml-2">routes/api.php</span>
                </figcaption>
<pre class="overflow-x-auto p-4 font-mono text-xs leading-7 sm:p-5 sm:text-sm"><span class="text-highlight">Route</span>::get(<span class="code-string">'/dev'</span>, fn () => [
    <span class="code-string">'{{ __('nome') }}'</span>  => <span class="code-string">'João Pedro'</span>,
    <span class="code-string">'back'</span>  => [<span class="code-string">'PHP'</span>, <span class="code-string">'Laravel'</span>, <span class="code-string">'MySQL'</span>],
    <span class="code-string">'front'</span> => [<span class="code-string">'Vue'</span>, <span class="code-string">'Nuxt'</span>],
    <span class="code-string">'infra'</span> => [<span class="code-string">'Linux'</span>, <span class="code-string">'deploy'</span>],
]);<span class="caret" aria-hidden="true"></span></pre>
            </figure>
        </div>
    </div>

    <div class="marquee border-y border-line bg-panel py-4" aria-hidden="true">
        <div class="marquee-track">
            {{-- Número par de cópias (a animação anda metade) e metade mais larga que qualquer tela. --}}
            @foreach (range(1, 6) as $copy)
                <ul class="marquee-list">
                    @foreach (['PHP', 'Laravel', 'MySQL', 'Vue.js', 'Nuxt', 'TypeScript', 'Tailwind CSS', 'Docker', 'Linux', 'Git', 'PHPUnit', 'PostgreSQL'] as $tech)
                        <li class="font-mono text-sm text-muted">{{ $tech }}</li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    </div>

    <div class="mx-auto max-w-6xl px-5">
        <dl class="reveal grid grid-cols-2 gap-4 pt-16 lg:grid-cols-4">
            @foreach ($p['facts'] as $fact)
                <div class="card flex flex-col-reverse justify-end p-5">
                    <dt class="text-sm text-muted">{{ $fact['label'] }}</dt>
                    <dd class="text-2xl font-semibold text-highlight sm:text-3xl">{{ $fact['value'] }}</dd>
                </div>
            @endforeach
        </dl>

        <section id="sobre" class="reveal pt-24">
            <h2 class="section-title">{{ __('Sobre') }}</h2>
            <p class="max-w-3xl text-xl leading-relaxed">{{ $p['headline'] }}</p>
            <div class="mt-8 grid gap-4 md:grid-cols-3">
                @foreach ($p['pillars'] as $pillar)
                    <article class="card card-hover p-6">
                        <p class="font-mono text-highlight" aria-hidden="true">0{{ $loop->iteration }}</p>
                        <h3 class="mt-3 text-lg font-semibold">{{ $pillar['title'] }}</h3>
                        <p class="mt-2 leading-relaxed text-muted">{{ $pillar['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="projetos" class="reveal pt-24">
            <h2 class="section-title">{{ __('Projetos') }}</h2>
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($p['work'] as $project)
                    <article class="card card-hover flex flex-col overflow-hidden">
                        <div class="skeleton aspect-[16/10] overflow-hidden">
                            <img src="{{ asset($project['image']) }}" alt="{{ __('Página inicial do site :name', ['name' => $project['title']]) }}" width="1265" height="800" loading="lazy" class="zoom size-full object-cover object-top">
                        </div>
                        <div class="flex grow flex-col p-5">
                            <h3 class="text-lg font-semibold">{{ $project['title'] }}</h3>
                            <p class="mt-1 font-mono text-xs text-highlight">{{ $project['context'] }}</p>
                            <p class="mt-2 grow text-sm leading-relaxed text-muted">{{ $project['description'] }}</p>
                            <p class="mt-4 text-xs text-muted">{{ implode(' · ', $project['stack']) }}</p>
                            <a href="{{ $project['url'] }}" target="_blank" rel="noopener" class="btn btn-ghost mt-4 text-sm">{{ __('Visitar site') }}<span class="sr-only">: {{ $project['title'] }}</span> ↗</a>
                        </div>
                    </article>
                @endforeach
            </div>

            <h3 class="mt-14 mb-5 text-lg font-semibold">{{ __('Testes técnicos e acadêmicos') }}</h3>
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($p['projects'] as $project)
                    <article class="card card-hover flex flex-col p-5">
                        <p class="font-mono text-xs text-highlight">{{ $project['context'] }}</p>
                        <h4 class="mt-2 text-lg font-semibold">{{ $project['title'] }}</h4>
                        <p class="mt-2 grow text-sm leading-relaxed text-muted">{{ $project['description'] }}</p>
                        <p class="mt-4 text-xs text-muted">{{ implode(' · ', $project['stack']) }}</p>
                        <a href="{{ $project['url'] }}" target="_blank" rel="noopener" class="btn btn-ghost mt-4 text-sm">{{ __('Ver código') }}<span class="sr-only">: {{ $project['title'] }}</span> ↗</a>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="reveal pt-24" aria-labelledby="processo">
            <h2 id="processo" class="section-title">{{ __('Como eu trabalho') }}</h2>
            <ol class="grid gap-4 lg:grid-cols-5">
                @foreach ($p['process'] as $step)
                    <li class="card card-hover p-5">
                        <span class="flex size-9 items-center justify-center rounded-full bg-accent font-mono font-semibold text-[#0e1116]" aria-hidden="true">{{ $loop->iteration }}</span>
                        <h3 class="mt-4 font-semibold">{{ $step['title'] }}</h3>
                        <p class="mt-1 text-sm leading-relaxed text-muted">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        <section id="habilidades" class="reveal pt-24">
            <h2 class="section-title">{{ __('Habilidades') }}</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($p['skills'] as $group => $items)
                    <div class="card p-5">
                        <h3 class="mb-3 font-semibold">{{ $group }}</h3>
                        <ul class="flex flex-wrap gap-2">
                            @foreach ($items as $item)
                                <li class="chip">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
            <p class="mt-6 border-l-4 border-accent pl-5"><strong>{{ __('Formação') }}:</strong> {{ $p['education']['course'] }}, {{ $p['education']['school'] }}.</p>
        </section>

        <section id="contato" class="reveal py-24">
            <h2 class="section-title">{{ __('Contato') }}</h2>
            <div class="grid gap-10 md:grid-cols-[1fr_1.3fr]">
                <div>
                    <p class="text-3xl leading-tight font-semibold">{{ __('Tem um projeto ou uma vaga?') }}</p>
                    <p class="mt-4 leading-relaxed text-muted">{{ __('Me escreva pelo formulário ou direto no e-mail.') }}</p>
                    <p class="mt-4"><a href="mailto:{{ $p['email'] }}" class="break-all text-highlight hover:underline">{{ $p['email'] }}</a></p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ $p['linkedin'] }}" target="_blank" rel="noopener" class="btn btn-ghost text-sm">LinkedIn ↗</a>
                        <a href="{{ $p['github'] }}" target="_blank" rel="noopener" class="btn btn-ghost text-sm">GitHub ↗</a>
                    </div>
                </div>
                <div id="contact-form"
                    data-privacy="{{ route((app()->getLocale() === 'en' ? 'en.' : '').'privacy') }}"
                    data-action="{{ route(app()->getLocale() === 'en' ? 'en.contact' : 'contact', [], false) }}"
                    data-labels="{{ json_encode([
                        'name' => __('Nome'),
                        'email' => __('E-mail'),
                        'message' => __('Mensagem'),
                        'consent' => __('Concordo com o uso dos meus dados para responder este contato, conforme a'),
                        'privacy' => __('Política de Privacidade'),
                        'send' => __('Enviar mensagem'),
                        'sending' => __('Enviando…'),
                        'tooMany' => __('Muitas tentativas. Aguarde um minuto e tente de novo.'),
                        'failed' => __('Não foi possível enviar. Recarregue a página ou use o e-mail da seção de contato.'),
                        'successTitle' => __('Mensagem enviada!'),
                        'errorTitle' => __('Algo deu errado'),
                        'close' => __('Fechar aviso'),
                    ], JSON_UNESCAPED_UNICODE) }}">
                    <noscript>{{ __('Ative o JavaScript para usar o formulário ou envie um e-mail.') }}</noscript>
                </div>
            </div>
        </section>
    </div>
@endsection
