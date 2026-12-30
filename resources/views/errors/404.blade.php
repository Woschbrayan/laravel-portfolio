@php(app()->setLocale(request()->is('pt', 'pt/*') ? 'pt_BR' : 'en'))
<x-layout :title="__('site.not_found.title')">
    <section class="intro">
        <h1>{{ __('site.not_found.title') }}</h1>
        <p><a class="button" href="{{ route(request()->is('pt', 'pt/*') ? 'pt.home' : 'en.home') }}">{{ __('site.not_found.action') }}</a></p>
    </section>
</x-layout>
