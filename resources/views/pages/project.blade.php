@php($prefix = array_search(app()->getLocale(), config('portfolio.locales')))
<x-layout :title="__('projects.'.$slug.'.name')" :description="__('projects.'.$slug.'.summary')" :image="'img/projects/'.$project['image']">
    <article class="case">
        <h1>{{ __("projects.$slug.name") }}</h1>
        <p class="lead">{{ __("projects.$slug.summary") }}</p>
        <p class="stack">{{ implode(', ', $project['stack']) }}</p>
        <x-screenshot :slug="$slug" :file="$project['image']" />
        <div class="text">
            <h2>{{ __('site.problem') }}</h2>
            <p>{{ __("projects.$slug.problem") }}</p>
            <h2>{{ __('site.solution') }}</h2>
            <p>{{ __("projects.$slug.solution") }}</p>
            <h2>{{ __('site.decisions') }}</h2>
            <ul>
                @foreach (__("projects.$slug.decisions") as $decision)
                    <li>{{ $decision }}</li>
                @endforeach
            </ul>
            <h2>{{ __('site.limits') }}</h2>
            <p>{{ __("projects.$slug.limits") }}</p>
            <p><a class="button" href="{{ $project['source'] }}">{{ __('site.source') }}</a></p>
        </div>
        <p class="next">{{ __('site.next') }}: <a href="{{ route("$prefix.project", $next) }}">{{ __("projects.$next.name") }}</a></p>
    </article>
</x-layout>
