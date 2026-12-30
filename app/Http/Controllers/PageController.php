<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['projects' => config('portfolio.projects')]);
    }

    public function project(string $slug): View
    {
        $projects = config('portfolio.projects');
        abort_unless(isset($projects[$slug]), 404);
        $slugs = array_keys($projects);

        return view('pages.project', [
            'slug' => $slug,
            'project' => $projects[$slug],
            'next' => $slugs[(array_search($slug, $slugs) + 1) % count($slugs)],
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function sitemap(): Response
    {
        $urls = [];
        foreach (array_keys(config('portfolio.locales')) as $prefix) {
            $urls[] = route("$prefix.home");
            $urls[] = route("$prefix.about");
            foreach (array_keys(config('portfolio.projects')) as $slug) {
                $urls[] = route("$prefix.project", $slug);
            }
        }

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
