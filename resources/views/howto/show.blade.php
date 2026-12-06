<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('howto.title') }} · AstroTarot</title>
    <meta name="description" content="{{ __('howto.lead') }}">
    <link rel="stylesheet" href="{{ $assetBase }}/app.css?v={{ filemtime(public_path('templates/art-deco/app.css')) }}">
</head>
<body>
<main class="app-shell">
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="AstroTarot">
                <span class="brand-mark" aria-hidden="true"><span>✦</span></span>
                <span class="brand-name">Astro<span>Tarot</span></span>
            </a>
            <div class="header-actions">
                <label class="language-select">
                    <span class="sr-only">{{ __('messages.language') }}</span>
                    <select onchange="window.location.href=this.value">
                        <option value="{{ route('locale.switch', 'hu') }}" @selected(app()->getLocale() === 'hu')>HU</option>
                        <option value="{{ route('locale.switch', 'en') }}" @selected(app()->getLocale() === 'en')>EN</option>
                    </select>
                </label>
                @auth
                    <a class="credits-back" href="{{ route('home') }}">{{ __('messages.credits_back_home') }}</a>
                @else
                    <a class="credits-back" href="{{ route('login') }}">{{ __('messages.login') }}</a>
                @endauth
            </div>
        </div>
    </header>

    @php($howtoImages = app()->getLocale() === 'en' ? 'images/howto/en' : 'images/howto')
    <article class="howto-page">
        <p class="credits-kicker">AstroTarot</p>
        <h1>{{ __('howto.title') }}</h1>
        <p class="howto-lead">{{ __('howto.lead') }}</p>
        <p class="howto-note">
            {{ __('howto.test') }}
            <a href="{{ route('login', ['register' => 1]) }}">{{ __('howto.register') }}</a>
        </p>

        <nav class="howto-contents" aria-label="{{ __('howto.contents') }}">
            <a href="#kerdes">{{ __('howto.question_title') }}</a>
            <a href="#kirakas">{{ __('howto.spread_title') }}</a>
            <a href="#huzas">{{ __('howto.draw_title') }}</a>
            <a href="#pakli">{{ __('howto.packs_title') }}</a>
            <a href="#igazi-pakli">{{ __('howto.real_title') }}</a>
            <a href="#kifejtes">{{ __('howto.reading_title') }}</a>
            <a href="#bemutatkozas">{{ __('howto.profile_title') }}</a>
            <a href="#naplo">{{ __('howto.history_title') }}</a>
        </nav>

        <section class="howto-step" id="kerdes">
            <h2>{{ __('howto.question_title') }}</h2>
            <img src="{{ asset($howtoImages.'/question.jpg') }}" alt="{{ __('howto.question_alt') }}" width="960" height="540">
            <p>{{ __('howto.question_body') }}</p>
            <a class="howto-link" href="{{ route('home', ['draw' => 1]) }}">{{ __('howto.start') }}</a>
        </section>

        <section class="howto-step" id="kirakas">
            <h2>{{ __('howto.spread_title') }}</h2>
            <img src="{{ asset($howtoImages.'/spread.jpg') }}" alt="{{ __('howto.spread_alt') }}" width="960" height="420">
            <p>{{ __('howto.spread_body') }}</p>
            <a class="howto-link" href="{{ route('home', ['draw' => 1]) }}">{{ __('howto.start') }}</a>
        </section>

        <section class="howto-step" id="huzas">
            <h2>{{ __('howto.draw_title') }}</h2>
            <img src="{{ asset($howtoImages.'/draw.jpg') }}" alt="{{ __('howto.draw_alt') }}" width="960" height="640">
            <p>{{ __('howto.draw_body') }}</p>
            <a class="howto-link" href="{{ route('home', ['draw' => 1]) }}">{{ __('howto.start') }}</a>
        </section>

        <section class="howto-step" id="pakli">
            <h2>{{ __('howto.packs_title') }}</h2>
            <img src="{{ asset($howtoImages.'/packs.jpg') }}" alt="{{ __('howto.packs_alt') }}" width="960" height="640">
            <p>{{ __('howto.packs_body') }}</p>
            <a class="howto-link" href="{{ route('home', ['draw' => 1]) }}">{{ __('howto.start') }}</a>
        </section>

        <section class="howto-step" id="igazi-pakli">
            <h2>{{ __('howto.real_title') }}</h2>
            <img src="{{ asset($howtoImages.'/real-deck.jpg') }}" alt="{{ __('howto.real_alt') }}" width="1200" height="280">
            <p>{{ __('howto.real_body') }}</p>
            <a class="howto-link" href="{{ route('home', ['draw' => 1]) }}">{{ __('howto.start') }}</a>
        </section>

        <section class="howto-step" id="kifejtes">
            <h2>{{ __('howto.reading_title') }}</h2>
            <p>{{ __('howto.reading_body') }}</p>
            <a class="howto-link" href="{{ route('home', ['draw' => 1]) }}">{{ __('howto.start') }}</a>
        </section>

        <section class="howto-step" id="bemutatkozas">
            <h2>{{ __('howto.profile_title') }}</h2>
            <p>{{ __('howto.profile_body') }}</p>
            <p class="howto-links">
                <a class="howto-link" href="{{ route('account.introduction') }}">{{ __('howto.profile_intro') }}</a>
                <a class="howto-link" href="{{ route('account.astro') }}">{{ __('howto.profile_astro') }}</a>
            </p>
        </section>

        <section class="howto-step" id="naplo">
            <h2>{{ __('howto.history_title') }}</h2>
            <p>{{ __('howto.history_body') }}</p>
            <a class="howto-link" href="{{ route('readings.history') }}">{{ __('howto.history_link') }}</a>
        </section>
    </article>

    @include('templates.art-deco.partials.site-footer')
</main>
</body>
</html>
