<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnglishContent
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale('en');

        $base = config('portfolio');
        $english = config('portfolio_en');
        $merged = array_replace($base, $english);

        // Projetos: traduz os textos e mantém links e imagens.
        foreach (['work', 'projects'] as $list) {
            $merged[$list] = array_replace_recursive($base[$list], $english[$list]);
        }

        config(['portfolio' => $merged]);

        return $next($request);
    }
}
