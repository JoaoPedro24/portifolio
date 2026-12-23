@extends('layouts.site')

@section('title', trim($__env->yieldContent('heading')).' · '.config('portfolio.name'))
@section('description', trim($__env->yieldContent('heading')).' · '.__('Portfólio de :name', ['name' => config('portfolio.name')]))

@section('content')
    <article class="legal mx-auto max-w-3xl px-5 pt-32 pb-20">
        <h1>@yield('heading')</h1>
        <p>{{ __('Última atualização: 21 de dezembro de 2026.') }}</p>
        @yield('body')
        <h2>{{ __('Contato') }}</h2>
        <p>{{ __('Responsável pelo site') }}: {{ config('portfolio.name') }}, <a href="mailto:{{ config('portfolio.email') }}">{{ config('portfolio.email') }}</a>.</p>
    </article>
@endsection
