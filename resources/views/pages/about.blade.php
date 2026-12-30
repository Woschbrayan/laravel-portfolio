<x-layout :title="__('site.about.title')">
    <article class="about">
        <div class="text">
            <h1>{{ __('site.about.title') }}</h1>
            @foreach (__('site.about.body') as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
            <h2>{{ __('site.about.skills') }}</h2>
            <dl>
                @foreach (__('site.about.areas') as $area => $tools)
                    <div>
                        <dt>{{ $area }}</dt>
                        <dd>{{ $tools }}</dd>
                    </div>
                @endforeach
            </dl>
            <h2>{{ __('site.about.education') }}</h2>
            <p>{{ __('site.about.degree') }}</p>
            <p><a href="{{ config('portfolio.paper') }}">{{ __('site.about.paper') }}</a></p>
            <h2>{{ __('site.about.contact') }}</h2>
            <p>{{ __('site.about.contact_text') }}</p>
            <p><a class="button" href="{{ config('portfolio.links.LinkedIn') }}">LinkedIn</a></p>
        </div>
        <img src="/img/brayan.jpg" alt="{{ __('site.about.photo') }}" width="560" height="700">
    </article>
</x-layout>
