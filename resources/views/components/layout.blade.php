@props(['title' => null, 'description' => __('site.description'), 'image' => 'img/projects/inventory.jpg'])
@php
    $locales = config('portfolio.locales');
    $prefix = array_search(app()->getLocale(), $locales);
    $other = $prefix === 'en' ? 'pt' : 'en';
    // The same page in the other language; error pages have no route name.
    $page = Str::after(Route::currentRouteName() ?? "$prefix.home", '.');
    $address = fn (string $locale) => route("$locale.$page", Route::current()?->parameters() ?? []);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ? "$title · Brayan Wosch" : 'Brayan Wosch · '.__('site.role') }}</title>
        <meta name="description" content="{{ $description }}">
        <meta property="og:title" content="{{ $title ?? 'Brayan Wosch' }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:image" content="{{ asset($image) }}">
        <link rel="canonical" href="{{ $address($prefix) }}">
        @foreach ($locales as $key => $locale)
            <link rel="alternate" hreflang="{{ str_replace('_', '-', $locale) }}" href="{{ $address($key) }}">
        @endforeach
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        @vite('resources/css/app.css')
    </head>
    <body>
        <a class="skip" href="#content">{{ __('site.skip') }}</a>
        <header class="site-header">
            <a class="brand" href="{{ route("$prefix.home") }}">Brayan Wosch</a>
            <nav aria-label="{{ __('site.nav.label') }}">
                <a href="{{ route("$prefix.home") }}#projects">{{ __('site.nav.projects') }}</a>
                <a href="{{ route("$prefix.about") }}" @if ($page === 'about') aria-current="page" @endif>{{ __('site.nav.about') }}</a>
                <a href="{{ $address($other) }}" lang="{{ $other }}">{{ __('site.language') }}</a>
            </nav>
        </header>
        <main id="content">{{ $slot }}</main>
        <footer class="site-footer">
            @foreach (config('portfolio.links') as $name => $url)
                <a href="{{ $url }}">{{ $name }}</a>
            @endforeach
        </footer>
    </body>
</html>
