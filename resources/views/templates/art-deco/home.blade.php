<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AstroTarot</title>
    <link rel="stylesheet" href="{{ $assetBase }}/app.css?v={{ filemtime(public_path('templates/art-deco/app.css')) }}">
</head>
<body>
<main
    class="app-shell"
    id="astrotarot-app"
    data-asset-base="{{ $assetBase }}"
    data-pack-base="{{ $packBase ?? asset('card-pack') }}"
    data-game='@json($gameConfig ?? [])'
    data-locale="{{ app()->getLocale() }}"
    data-locale-switch-url="/locale/__LOCALE__"
    data-reading-url="{{ route('reading', absolute: false) }}"
    data-classify-url="{{ route('reading.classify', absolute: false) }}"
    data-choose-spread-url="{{ route('reading.choose-spread', absolute: false) }}"
    data-birth-profile-url="{{ auth()->check() ? route('account.birth-profiles.store', absolute: false) : '' }}"
    data-reading-feedback-url="{{ route('reading.feedback', absolute: false) }}"
    data-export-pdf-url="{{ auth()->check() ? route('reading.export.pdf', absolute: false) : '' }}"
    data-export-email-url="{{ auth()->check() ? route('reading.export.email', absolute: false) : '' }}"
    data-share-url="{{ auth()->check() ? route('reading.share.create', absolute: false) : '' }}"
    data-user-email="{{ auth()->check() && ! auth()->user()->isProvisional() ? (auth()->user()->email ?? '') : '' }}"
    data-feature-access='@json($featureAccess ?? [])'
    data-credits-packages-url="{{ route('credits.packages') }}"
    data-min-question-chars="{{ $minQuestionChars }}"
    data-llm-enabled="{{ !empty($llmEnabled) ? '1' : '0' }}"
    data-authenticated="{{ auth()->check() ? '1' : '0' }}"
    data-provisional="{{ auth()->user()?->isProvisional() ? '1' : '0' }}"
    data-credits="{{ auth()->check() ? (int) auth()->user()->credits : 0 }}"
    data-open-auth="{{ ($errors->any() && (! auth()->check() || auth()->user()->isProvisional())) ? '1' : '0' }}"
    data-draw-profile='@json($drawProfile)'
>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ __('messages.brand_home') }}">
                <span class="brand-mark" aria-hidden="true"><span>✦</span></span>
                <span class="brand-name">Astro<span>Tarot</span></span>
            </a>
            <div class="header-actions">
                @auth
                    @if ($paidFeaturesEnabled)
                    <span class="feature-control">
                        @if (!empty($canOpenCredits))
                            <a
                                class="credits-chip"
                                href="{{ route('credits.packages') }}"
                                title="{{ __('messages.credits_label') }}"
                                aria-label="{{ __('messages.credits_balance', ['count' => (int) auth()->user()->credits]) }}"
                            >
                                <svg class="credits-chip-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <circle cx="12" cy="12" r="9.25" fill="none" stroke="currentColor" stroke-width="1.4"/>
                                    <circle cx="12" cy="12" r="6.4" fill="none" stroke="currentColor" stroke-width="1.1" opacity=".7"/>
                                    <text x="12" y="12.6" text-anchor="middle" dominant-baseline="middle" font-size="8.5" font-family="Georgia, serif" fill="currentColor">✦</text>
                                </svg>
                                <span data-credits-balance>{{ (int) auth()->user()->credits }}</span>
                            </a>
                        @else
                            <span
                                class="credits-chip"
                                title="{{ __('messages.credits_label') }}"
                                aria-label="{{ __('messages.credits_balance', ['count' => (int) auth()->user()->credits]) }}"
                            >
                                <svg class="credits-chip-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <circle cx="12" cy="12" r="9.25" fill="none" stroke="currentColor" stroke-width="1.4"/>
                                    <circle cx="12" cy="12" r="6.4" fill="none" stroke="currentColor" stroke-width="1.1" opacity=".7"/>
                                    <text x="12" y="12.6" text-anchor="middle" dominant-baseline="middle" font-size="8.5" font-family="Georgia, serif" fill="currentColor">✦</text>
                                </svg>
                                <span data-credits-balance>{{ (int) auth()->user()->credits }}</span>
                            </span>
                        @endif
                        <x-feature-marks feature="credits.packages" />
                    </span>
                    @endif
                @endauth
                <label class="language-select">
                    <span class="sr-only">Language</span>
                    <select data-language>
                        <option value="hu" @selected(app()->getLocale() === 'hu')>HU</option>
                        <option value="en" @selected(app()->getLocale() === 'en')>EN</option>
                    </select>
                </label>
                <button class="menu-button" type="button" data-menu-open aria-expanded="false">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <div class="menu-backdrop" data-menu-backdrop></div>
    <aside class="side-menu" data-side-menu aria-hidden="true">
        <div class="menu-top">
            <span>AstroTarot</span>
            <button type="button" data-menu-close data-aria="close" aria-label="{{ __('messages.close') }}">×</button>
        </div>
        <nav>
            @auth
                <p class="menu-credits" data-credits-balance-wrap>
                    {{ __('messages.credits_label') }}:
                    <strong data-credits-balance>{{ (int) auth()->user()->credits }}</strong>
                </p>
                @php $menuIndex = 1; @endphp
                <a href="{{ route('blog.index') }}"><span>{{ str_pad((string) $menuIndex++, 2, '0', STR_PAD_LEFT) }}</span>{{ __('messages.blog_title') }}<b>↗</b></a>
                <a href="{{ route('howto') }}"><span>{{ str_pad((string) $menuIndex++, 2, '0', STR_PAD_LEFT) }}</span>{{ __('messages.footer_howto') }}<b>↗</b></a>
                @if($realAdmin)
                    <a href="{{ route('admin.ephemeris.index') }}"><span>{{ str_pad((string) $menuIndex++, 2, '0', STR_PAD_LEFT) }}</span>Admin<b>↗</b></a>
                @endif
                @if(!empty($canOpenCredits) && $paidFeaturesEnabled)
                    <a href="{{ route('credits.packages') }}"><span>{{ str_pad((string) $menuIndex++, 2, '0', STR_PAD_LEFT) }}</span><span class="menu-link-text">{{ __('messages.credits_menu') }}<x-feature-marks feature="credits.packages" /></span><b>↗</b></a>
                @endif
                @if(!empty($canOpenAccount))
                    <a href="{{ route('account.show') }}"><span>{{ str_pad((string) $menuIndex++, 2, '0', STR_PAD_LEFT) }}</span><span class="menu-link-text">{{ __('messages.account_menu') }}<x-feature-marks feature="account.show" /></span><b>↗</b></a>
                    <a href="{{ route('account.introduction') }}"><span>{{ str_pad((string) $menuIndex++, 2, '0', STR_PAD_LEFT) }}</span><span class="menu-link-text">{{ __('messages.intro_menu') }}<x-feature-marks feature="account.show" /></span><b>↗</b></a>
                @endif
                <a href="{{ route('account.astro') }}"><span>{{ str_pad((string) $menuIndex++, 2, '0', STR_PAD_LEFT) }}</span><span class="menu-link-text">{{ __('messages.astro_menu') }}</span><b>↗</b></a>
                @if(!empty($canViewHistory))
                    <a href="{{ route('readings.history') }}"><span>{{ str_pad((string) $menuIndex++, 2, '0', STR_PAD_LEFT) }}</span><span class="menu-link-text">{{ __('messages.history_menu') }}<x-feature-marks feature="readings.history" /></span><b>↗</b></a>
                @endif
                @if(auth()->user()->isProvisional())
                    <button type="button" data-auth-open data-auth-tab="register"><span>{{ str_pad((string) $menuIndex++, 2, '0', STR_PAD_LEFT) }}</span>{{ __('messages.guest_prompt_auth') }}<b>↗</b></button>
                @endif
                @if($realAdmin)
                    @include('partials.view-as-switch')
                @else
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"><span>{{ str_pad((string) $menuIndex++, 2, '0', STR_PAD_LEFT) }}</span>{{ __('messages.logout') }}<b>↗</b></button>
                    </form>
                @endif
            @else
                <a href="{{ route('blog.index') }}"><span>01</span>{{ __('messages.blog_title') }}<b>↗</b></a>
                <a href="{{ route('howto') }}"><span>02</span>{{ __('messages.footer_howto') }}<b>↗</b></a>
                <button type="button" data-auth-open><span>03</span>{{ __('messages.login') }}<b>↗</b></button>
                @include('partials.view-as-switch', ['withAdminLink' => true])
            @endauth
        </nav>
        <p data-copy="brandMark">{{ __('messages.brand_mark') }}</p>
    </aside>

    @if (session('credits_welcome') && $paidFeaturesEnabled)
        <div class="credits-welcome" data-credits-welcome role="status">
            <button type="button" class="credits-welcome-close" data-credits-welcome-close data-aria="close" aria-label="{{ __('messages.close') }}">×</button>
            <p class="credits-welcome-kicker">AstroTarot</p>
            <h2>{{ __('messages.credits_welcome_title') }}</h2>
            <p>{{ __('messages.credits_welcome_body') }}</p>
            <a class="credits-welcome-link" href="{{ route('credits.packages') }}">{{ __('messages.credits_menu') }}<x-feature-marks feature="credits.packages" /></a>
        </div>
    @endif

    <div class="flow-modal" data-question-modal>
        <form class="flow-modal-card" data-question-form>
            <button type="button" class="flow-modal-close" data-question-close data-aria="close" aria-label="{{ __('messages.close') }}">×</button>
            <h2 data-copy="questionHeading">Tedd fel a kérdésed, amire választ szeretnél kapni. Minél pontosabban leírod, annál pontosabb választ fogsz kapni.</h2>
            <label class="question-field" data-question-wrap>
                <textarea data-question rows="4" maxlength="280" placeholder="Mi az, amire most igazán szeretnél választ kapni? Ha csak általános kifejtést szeretnél, hagyd üresen, és kattints a Tovább gombra!"></textarea>
                <span>0/280</span>
            </label>
            <p class="flow-note" data-question-note></p>
            <div class="flow-modal-actions">
                <button type="button" class="spread-pick-open" data-question-pick data-copy="spreadPick">Kirakás választása</button>
                <button type="submit" data-question-send data-copy="questionSend">Tovább</button>
            </div>
        </form>
    </div>

    <div class="flow-modal" data-spread-picker hidden>
        <div class="flow-modal-card spread-picker-card">
            <button type="button" class="flow-modal-close" data-spread-picker-close data-aria="close" aria-label="{{ __('messages.close') }}">×</button>
            <h2 data-copy="spreadPickerTitle">Válassz kirakást</h2>
            <div data-spread-picker-list></div>
        </div>
    </div>

    <div class="flow-modal" data-pack-picker hidden>
        <div class="flow-modal-card spread-picker-card">
            <button type="button" class="flow-modal-close" data-pack-picker-close data-aria="close" aria-label="{{ __('messages.close') }}">×</button>
            <h2 data-copy="packPickerTitle">Válassz paklit</h2>
            <div data-pack-picker-list></div>
        </div>
    </div>

    <div class="flow-modal" data-consent-modal hidden>
        <div class="flow-modal-card">
            <div data-consent-ask>
                <h2 data-copy="consentTitle">Születési adat</h2>
                <p data-consent-lead></p>
                <div class="flow-modal-actions">
                    <button type="button" data-consent-no data-copy="consentNo">Nem</button>
                    <button type="button" data-consent-yes data-copy="consentYes">Igen</button>
                </div>
            </div>
            <form data-consent-form hidden>
                <h2 data-copy="consentFormTitle">Kit küldjünk?</h2>
                <p class="flow-note" data-consent-saved-note hidden></p>
                <div class="flow-fields" data-consent-user-block hidden>
                    <p data-copy="consentSelf">Saját adat</p>
                    <label>
                        <span data-copy="consentWhen">Születés ideje</span>
                        <input type="datetime-local" data-consent-user-at>
                    </label>
                    <label>
                        <span data-copy="consentCountry">Ország</span>
                        <input type="text" data-consent-user-country maxlength="80">
                    </label>
                    <label>
                        <span data-copy="consentCity">Város</span>
                        <input type="text" data-consent-user-city maxlength="120">
                    </label>
                    <label>
                        <span data-copy="consentIntro">Bemutatkozás</span>
                        <textarea data-consent-user-intro rows="2" maxlength="500"></textarea>
                    </label>
                </div>
                <div class="flow-fields" data-consent-relation-block hidden>
                    <label>
                        <span data-copy="consentRelation">Kapcsolati személy</span>
                        <select data-consent-relation-select></select>
                    </label>
                    <div data-consent-relation-new hidden>
                        <label>
                            <span data-copy="consentLabel">Név</span>
                            <input type="text" data-consent-relation-label maxlength="80">
                        </label>
                        <label>
                            <span data-copy="consentWhen">Születés ideje</span>
                            <input type="datetime-local" data-consent-relation-at>
                        </label>
                        <label>
                            <span data-copy="consentCountry">Ország</span>
                            <input type="text" data-consent-relation-country maxlength="80">
                        </label>
                        <label>
                            <span data-copy="consentCity">Város</span>
                            <input type="text" data-consent-relation-city maxlength="120">
                        </label>
                        <label>
                            <span data-copy="consentIntro">Bemutatkozás</span>
                            <textarea data-consent-relation-intro rows="2" maxlength="500"></textarea>
                        </label>
                    </div>
                </div>
                <p class="flow-note" data-consent-note></p>
                <div class="flow-modal-actions">
                    <button type="button" data-consent-skip data-copy="consentSkip">Adat nélkül folytatom</button>
                    <button type="submit" data-copy="consentContinue">Tovább</button>
                </div>
            </form>
        </div>
    </div>

    <section class="deck-section" data-pick-stage aria-labelledby="deck-heading">
        <div class="compact-question">
            @php
                $spreadChoices = $gameConfig['choices'] ?? [];
            @endphp
            <div class="spread-bar">
                <h1 id="deck-heading" class="game-description" data-game-description>
                    <span class="spread-kicker" data-spread-kicker hidden></span>
                    <span class="spread-summary" data-spread-summary>{{ __('messages.pick_card') }}</span>
                    <span class="spread-blurb" data-spread-blurb hidden></span>
                </h1>
                <button class="spread-change" type="button" data-spread-open hidden>{{ __('messages.spread_change') }}</button>
            </div>
            <form class="spread-panel" data-spread-panel method="get" action="{{ route('home') }}" hidden>
                <input type="hidden" name="spread" value="1">
                @guest
                    <input type="hidden" name="draw" value="1">
                @endguest
                <label>
                    <span data-copy="spreadGame">{{ __('messages.spread_game') }}</span>
                    <select name="game" data-spread-game>
                        @foreach ($spreadChoices['games'] ?? [] as $choice)
                            <option
                                value="{{ $choice['id'] }}"
                                data-types="{{ implode(',', $choice['types'] ?? []) }}"
                                data-name-hu="{{ $choice['name_hu'] }}"
                                data-name-en="{{ $choice['name_en'] }}"
                                @selected((int) ($spreadChoices['selected_game'] ?? 0) === (int) $choice['id'])
                            >{{ app()->getLocale() === 'en' ? $choice['name_en'] : $choice['name_hu'] }}</option>
                        @endforeach
                    </select>
                </label>
                @foreach (\App\Models\CardPack::FIGURE_TYPES as $packType)
                    <label data-pack-type="{{ $packType }}">
                        <span><span data-copy="spreadPack">{{ __('messages.spread_pack') }}</span> · {{ __('admin.packs.type_'.$packType) }}</span>
                        <select name="pack_{{ $packType }}">
                            <option value="" data-name-hu="{{ __('messages.spread_default', [], 'hu') }}" data-name-en="{{ __('messages.spread_default', [], 'en') }}">{{ __('messages.spread_default') }}</option>
                            @foreach ($gameConfig['pack_options'][$packType] ?? [] as $pack)
                                <option
                                    value="{{ $pack['slug'] }}"
                                    data-name-hu="{{ $pack['name_hu'] ?? $pack['name'] }}"
                                    data-name-en="{{ $pack['name_en'] ?? $pack['name'] }}"
                                    @selected(($spreadChoices['selected_packs'][$packType] ?? '') === $pack['slug'])
                                >{{ $pack['name'] }}</option>
                            @endforeach
                        </select>
                    </label>
                @endforeach
                <label>
                    <span data-copy="spreadBack">{{ __('messages.spread_back') }}</span>
                    <select name="back" data-spread-back>
                        <option value="" data-preview="" data-name-hu="{{ __('messages.spread_default', [], 'hu') }}" data-name-en="{{ __('messages.spread_default', [], 'en') }}">{{ __('messages.spread_default') }}</option>
                        @foreach ($spreadChoices['backs'] ?? [] as $back)
                            <option
                                value="{{ $back['id'] }}"
                                data-preview="{{ $back['preview'] }}"
                                data-name-hu="{{ $back['name_hu'] }}"
                                data-name-en="{{ $back['name_en'] }}"
                                @selected((int) ($spreadChoices['selected_back'] ?? 0) === (int) $back['id'])
                            >{{ app()->getLocale() === 'en' ? $back['name_en'] : $back['name_hu'] }}</option>
                        @endforeach
                    </select>
                </label>
                <img class="spread-back-preview" data-spread-back-preview alt="" hidden>
                <div class="spread-panel-actions">
                    <button type="submit" data-copy="spreadApply">{{ __('messages.spread_apply') }}</button>
                    <button type="button" data-spread-close data-copy="spreadClose">{{ __('messages.spread_close') }}</button>
                </div>
            </form>
            <div class="question-meta">
                <div class="deck-tools">
                    <button type="button" class="deck-tool" data-pack-pick data-copy="packPick" title="Itt választhatsz paklit ha nem az alapértelmezettet szeretnéd.">Pakli választás</button>
                    <button type="button" class="deck-tool" data-real-deck data-copy="realDeck" aria-pressed="false" title="Ha fizikai paklival rakod ki, itt tudod kiválasztani a húzott lapokat és az LLM kifejti.">Igazi pakli</button>
                </div>
                <x-feature-marks feature="reading.initial" />
            </div>
        </div>

        <aside class="slot-coach" data-slot-coach hidden>
            <p class="slot-coach-kicker" data-slot-coach-kicker></p>
            <h2 data-slot-coach-title></h2>
            <p data-slot-coach-text></p>
        </aside>
        <p class="deck-phase-label" data-deck-label></p>
        <div class="deck-wrap is-locked" data-deck-wrap>
            <button class="deck-arrow left" type="button" data-scroll-left aria-label="{{ __('messages.scroll_left') }}">‹</button>
            <div class="deck-slider" data-deck-slider role="list"></div>
            <button class="deck-arrow right" type="button" data-scroll-right aria-label="{{ __('messages.scroll_right') }}">›</button>
        </div>
    </section>

    <section class="reading-panel">
        <div class="result-header" data-result-header hidden>
            <p class="asked-question" data-asked-question></p>
            <button class="reading-followup-reset" type="button" data-reset>Új húzás</button>
        </div>

        <div class="chosen-grid" data-chosen-grid aria-live="polite"></div>

        <article class="reading-inline" data-reading-result hidden>
            <p class="reading-inline-kicker" data-reading-kicker></p>
            <h2 class="reading-inline-title" data-reading-title></h2>
            <div class="reading-inline-body" data-reading-body></div>
            <form class="reading-feedback" data-reading-feedback hidden>
                <p class="reading-feedback-title" data-copy="feedbackTitle">Adj visszajelzést a pontosabb válaszokért!</p>
                <div class="reading-feedback-row">
                    <label class="reading-feedback-label">
                        <span data-copy="feedbackRating">Értékelés</span>
                        <select data-feedback-rating>
                            <option value="">—</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select>
                    </label>
                    <label class="reading-feedback-label">
                        <span data-copy="feedbackVerdict">Minősítés</span>
                        <select data-feedback-verdict>
                            <option value="">—</option>
                            <option value="useful" data-name-hu="hasznos" data-name-en="useful">hasznos</option>
                            <option value="too_spiritual" data-name-hu="túl spiri" data-name-en="too spiritual">túl spiri</option>
                            <option value="too_complex" data-name-hu="túl bonyolult" data-name-en="too complicated">túl bonyolult</option>
                            <option value="too_general" data-name-hu="túl általános" data-name-en="too general">túl általános</option>
                            <option value="useless" data-name-hu="haszontalan" data-name-en="useless">haszontalan</option>
                        </select>
                    </label>
                </div>
                <textarea class="reading-feedback-input" data-feedback-comment rows="3" maxlength="1000" placeholder="Megjegyzés"></textarea>
                <div class="reading-followup-actions">
                    <button type="button" class="reading-followup-send" data-feedback-send data-copy="feedbackSend">Elküldöm</button>
                </div>
                <p class="reading-feedback-status" data-feedback-status></p>
            </form>
            <div class="reading-offer" data-reading-offer hidden>
                <p class="reading-offer-text" data-reading-offer-text></p>
                <div class="reading-offer-form" data-reading-offer-form hidden>
                    <label class="reading-offer-label"><span data-offer-when-label></span>
                        <input type="datetime-local" data-offer-at>
                    </label>
                    <label class="reading-offer-label"><span data-offer-country-label></span>
                        <input type="text" data-offer-country maxlength="80">
                    </label>
                    <label class="reading-offer-label"><span data-offer-city-label></span>
                        <input type="text" data-offer-city maxlength="120">
                    </label>
                    <label class="reading-offer-label"><span data-offer-gender-label></span>
                        <select data-offer-gender>
                            <option value=""></option>
                            <option value="female" data-offer-gender-female></option>
                            <option value="male" data-offer-gender-male></option>
                            <option value="other" data-offer-gender-other></option>
                        </select>
                    </label>
                    <label class="reading-offer-label"><span data-offer-intro-label></span>
                        <textarea data-offer-intro rows="3" maxlength="500"></textarea>
                    </label>
                </div>
                <div class="reading-followup-actions">
                    <button type="button" class="reading-followup-send" data-reading-offer-yes></button>
                    <button type="button" class="reading-followup-expand" data-reading-offer-no></button>
                </div>
            </div>
            <p class="reading-inline-source" data-reading-source hidden></p>
            <div class="reading-followup" data-reading-followup hidden>
                <label class="reading-followup-label" for="reading-followup-input" data-reading-followup-label>Pontosítást kérek…</label>
                <textarea id="reading-followup-input" class="reading-followup-input" data-reading-followup-input rows="3" maxlength="500" placeholder="Pontosítást kérek…"></textarea>
                <div class="reading-followup-actions">
                    <x-feature-control feature="reading.clarify">
                        <button type="button" class="reading-followup-send" data-reading-followup-send>Elküld</button>
                    </x-feature-control>
                    <button type="button" class="spread-pick-open" data-reading-followup-pick hidden data-copy="spreadPick">Kirakás választása</button>
                    <x-feature-control feature="reading.expand">
                        <button type="button" class="reading-followup-expand" data-reading-followup-expand>Bővebb kifejtést kérek</button>
                    </x-feature-control>
                    <button type="button" class="reading-followup-reset" data-reset>Új húzás</button>
                </div>
            </div>
            <div class="reading-share" data-reading-share hidden>
                <p class="reading-share-label" data-reading-share-label>{{ __('messages.share_label') }}</p>
                <div class="reading-share-actions">
                    <x-feature-control class="feature-control-icon" feature="reading.export.pdf">
                        <button type="button" class="reading-share-btn reading-share-icon" data-share-pdf title="{{ __('messages.share_pdf') }}" aria-label="{{ __('messages.share_pdf') }}">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm1 7V3.5L18.5 9H15zM8 13h2.5a1.5 1.5 0 0 1 0 3H9v2H8v-5zm1 1v1.5h1.5a.5.5 0 0 0 0-1H9zm4.5 0H14a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5h-.5a.5.5 0 0 1-.5-.5v-3a.5.5 0 0 1 .5-.5zm0 1v2h.5v-2h-.5zM16 13h3v1h-2v1h1.5v1H17v1h-1v-4z"/></svg>
                        </button>
                    </x-feature-control>
                    <x-feature-control class="feature-control-icon" feature="reading.export.email">
                        <button type="button" class="reading-share-btn reading-share-icon" data-share-email title="{{ __('messages.share_email') }}" aria-label="{{ __('messages.share_email') }}">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5L4 8V6l8 5 8-5v2z"/></svg>
                        </button>
                    </x-feature-control>
                    <x-feature-control class="feature-control-icon" feature="reading.share">
                        <button type="button" class="reading-share-btn reading-share-icon reading-share-fb" data-share-facebook title="{{ __('messages.share_facebook') }}" aria-label="{{ __('messages.share_facebook') }}">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M22 12.07C22 6.48 17.52 2 11.93 2S1.86 6.48 1.86 12.07c0 5.02 3.66 9.18 8.44 9.93v-7.03H7.9v-2.9h2.4V9.84c0-2.37 1.41-3.68 3.57-3.68 1.03 0 2.12.18 2.12.18v2.33h-1.2c-1.18 0-1.55.73-1.55 1.48v1.78h2.64l-.42 2.9h-2.22V22c4.78-.75 8.44-4.91 8.44-9.93z"/></svg>
                        </button>
                    </x-feature-control>
                </div>
            </div>
        </article>
    </section>

    <div class="draw-reveal" data-draw-reveal hidden>
        <figure class="draw-reveal-card">
            <img data-draw-reveal-image alt="">
            <span class="celestial-helper" data-draw-reveal-helper-wrap hidden>
                <span class="celestial-helper-label" data-draw-reveal-helper-label></span>
                <img class="celestial-helper-card" data-draw-reveal-helper alt="" hidden>
            </span>
        </figure>
    </div>

    <div class="reading-toast" data-reading-toast hidden>
        <span class="reading-toast-dot" aria-hidden="true"></span>
        <span data-reading-toast-text></span>
        <button type="button" class="reading-toast-close" data-reading-toast-close data-aria="close" aria-label="{{ __('messages.close') }}">×</button>
    </div>

    @if (! auth()->check() || auth()->user()->isProvisional())
        @include('templates.art-deco.partials.auth-modal', [
            'registrationEnabled' => $registrationEnabled ?? true,
            'authOpen' => $errors->any(),
            'authStartTab' => old('name') ? 'register' : 'login',
        ])
    @endif

    @if (auth()->user()?->isProvisional())
        <div class="auth-modal" data-guest-prompt hidden>
            <div class="auth-modal-backdrop" data-guest-prompt-cancel></div>
            <div class="auth-modal-panel" role="dialog" aria-modal="true" aria-labelledby="guest-prompt-lead">
                <button type="button" class="auth-modal-close" data-guest-prompt-cancel data-aria="close" aria-label="{{ __('messages.close') }}">×</button>
                <p class="auth-modal-lead" id="guest-prompt-lead">{{ __('messages.auth_modal_lead') }}</p>
                <div class="guest-prompt-actions">
                    <button type="button" class="auth-submit" data-guest-prompt-auth>{{ __('messages.guest_prompt_auth') }}</button>
                    <button type="button" class="auth-submit auth-guest-btn" data-guest-prompt-skip>{{ __('messages.guest_prompt_skip') }}</button>
                </div>
            </div>
        </div>
    @endif

    @include('templates.art-deco.partials.site-footer', ['hideViewAs' => true])
</main>

<script src="{{ $assetBase }}/app.js?v={{ filemtime(public_path('templates/art-deco/app.js')) }}" defer></script>
</body>
</html>
