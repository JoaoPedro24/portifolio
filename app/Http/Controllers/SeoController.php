<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = collect(['home', 'privacy', 'cookies', 'terms', 'en.home', 'en.privacy', 'en.cookies', 'en.terms'])
            ->map(fn (string $name) => '<url><loc>'.e(route($name)).'</loc></url>')
            ->implode('');

        return response('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$urls.'</urlset>')
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        return response("User-agent: *\nAllow: /\n\nSitemap: ".url('sitemap.xml')."\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function llms(): Response
    {
        $p = config('portfolio');
        $projects = collect($p['work'])->map(fn (array $w) => "- [{$w['title']}]({$w['url']}): {$w['description']}")->implode("\n");

        return response("# {$p['name']}\n\n> {$p['headline']}\n\n{$p['summary']}\n\n## Projetos profissionais (realizados na CentrionWeb)\n\n{$projects}\n\n## Contato\n\n- E-mail: {$p['email']}\n- GitHub: {$p['github']}\n- LinkedIn: {$p['linkedin']}\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
