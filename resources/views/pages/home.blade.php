@php($prefix = array_search(app()->getLocale(), config('portfolio.locales')))
<x-layout>
    <section class="intro">
        <h1>{{ __('site.intro') }}</h1>
        <p>{{ __('site.place') }}</p>
    </section>
    <section id="projects" aria-label="{{ __('site.nav.projects') }}">
        @foreach ($projects as $slug => $project)
            <article class="project">
                <x-screenshot :slug="$slug" :file="$project['image']" :loading="$loop->first ? 'eager' : 'lazy'" />
                <div>
                    <h2><a href="{{ route("$prefix.project", $slug) }}">{{ __("projects.$slug.name") }}</a></h2>
                    <p>{{ __("projects.$slug.summary") }}</p>
                    <p class="stack">{{ implode(', ', $project['stack']) }}</p>
                </div>
            </article>
        @endforeach
    </section>
</x-layout>
