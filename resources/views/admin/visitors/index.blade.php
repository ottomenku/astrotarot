@extends('layouts.app')

@section('content')
    @include('admin.partials.nav')

    <main class="card">
        <h1>{{ __('admin.visitors.title') }}</h1>
        <p class="muted">{{ __('admin.visitors.times_note') }}</p>

        <form method="GET" action="{{ route('admin.visitors.index') }}" class="row" style="margin-bottom:1rem">
            <div class="field">
                <label for="q">{{ __('admin.visitors.search') }}</label>
                <input id="q" name="q" value="{{ request('q') }}" placeholder="{{ __('admin.visitors.search_placeholder') }}">
            </div>
            <div class="field">
                <label for="kind">{{ __('admin.visitors.kind') }}</label>
                <select id="kind" name="kind">
                    <option value="">{{ __('admin.visitors.kind_all') }}</option>
                    <option value="human" @selected(request('kind') === 'human')>{{ __('admin.visitors.kind_human') }}</option>
                    <option value="bot" @selected(request('kind') === 'bot')>{{ __('admin.visitors.kind_bot') }}</option>
                </select>
            </div>
            <div class="field" style="align-self:end">
                <button type="submit">{{ __('admin.visitors.filter') }}</button>
            </div>
        </form>

        @forelse ($visits as $row)
            @php($group = $pages->get($row->visit_id, collect()))
            @php($first = $group->first())
            @php($last = $group->last())
            @if ($first)
            @php($email = $group->reverse()->first(fn ($page) => filled($page->email))?->email)
            @php($plan = $group->reverse()->first(fn ($page) => filled($page->plan))?->plan ?: 'noname')
            @php($screen = $group->reverse()->first(fn ($page) => filled($page->screen))?->screen)
            @php($referrer = $group->first(fn ($page) => filled($page->referrer))?->referrer)
            <article class="visitor-card">
                <div class="visitor-head">
                    <strong>{{ $first->arrived_at?->timezone('Europe/Budapest')->format('Y-m-d H:i:s') }}</strong>
                    <span class="muted">–</span>
                    @if ($last?->left_at)
                        <strong>{{ $last->left_at->timezone('Europe/Budapest')->format('Y-m-d H:i:s') }}</strong>
                    @else
                        <span class="muted">{{ __('admin.visitors.open') }}</span>
                    @endif
                    <span>{{ $first->is_bot ? __('admin.visitors.bot') : __('admin.visitors.human') }}@if ($first->bot_name) · {{ $first->bot_name }}@endif</span>
                    <span>{{ __('admin.visitors.plans.'.$plan) }}</span>
                </div>
                <div>{{ $email ?: '—' }}</div>
                <div class="muted">
                    {{ __('admin.visitors.ip') }}: {{ $first->ip ?: '—' }}
                    @if ($first->placeLabel() !== '')
                        · {{ $first->placeLabel() }}
                    @endif
                </div>
                <div class="muted">
                    {{ trim(($first->browser ?: '').' '.($first->browser_version ?: '')) ?: '—' }}
                    · {{ trim(($first->os ?: '').' '.($first->os_version ?: '')) ?: '—' }}
                    · {{ $screen ?: '—' }}
                </div>
                <div>
                    <span class="muted">{{ __('admin.visitors.landing') }}:</span>
                    @if (str_starts_with((string) $first->url, 'http'))
                        <a href="{{ $first->url }}">{{ $first->url }}</a>
                    @else
                        {{ $first->url }}
                    @endif
                </div>
                <div>
                    <span class="muted">{{ __('admin.visitors.referrer') }}:</span>
                    @if (is_string($referrer) && str_starts_with($referrer, 'http'))
                        <a href="{{ $referrer }}">{{ $referrer }}</a>
                    @else
                        {{ __('admin.visitors.direct') }}
                    @endif
                </div>
                <div class="visitor-path">
                    <span class="muted">{{ __('admin.visitors.clicks') }}:</span>
                    @foreach ($group as $page)
                        @if (! $loop->first)<span aria-hidden="true">→</span>@endif
                        <a href="{{ $page->url }}">{{ \App\Support\VisitorPageLabel::name($page->path) }}</a>
                    @endforeach
                </div>
                <div style="margin-top:.35rem">
                    <a href="{{ route('admin.visitors.show', $first->visit_id) }}">{{ __('admin.visitors.detail') }}</a>
                </div>
            </article>
            @endif
        @empty
            <p class="muted">{{ __('admin.visitors.empty') }}</p>
        @endforelse

        <div style="margin-top:1rem">
            {{ $visits->links() }}
        </div>
    </main>
@endsection

@push('scripts')
    <style>
        .visitor-card { border-top: 1px solid var(--line); padding: .9rem 0; }
        .visitor-head { display: flex; flex-wrap: wrap; gap: .45rem .8rem; align-items: baseline; margin-bottom: .25rem; }
        .visitor-path { display: flex; flex-wrap: wrap; gap: .35rem; align-items: center; margin-top: .25rem; }
        .visitor-card a { overflow-wrap: anywhere; }
    </style>
@endpush
