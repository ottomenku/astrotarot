@extends('layouts.app')

@section('content')
    @include('admin.partials.nav')

    <main class="card">
        <p><a href="{{ route('admin.visitors.index') }}">← {{ __('admin.visitors.back') }}</a></p>
        <h1>{{ __('admin.visitors.detail') }}</h1>
        <p class="muted">{{ __('admin.visitors.times_note') }}</p>
        <p>
            {{ $visit->is_bot ? __('admin.visitors.bot') : __('admin.visitors.human') }}
            @if ($visit->bot_name) · {{ $visit->bot_name }} @endif
            · {{ __('admin.visitors.plans.'.($pages->reverse()->first(fn ($page) => filled($page->plan))?->plan ?: 'noname')) }}
            · {{ $pages->reverse()->first(fn ($page) => filled($page->email))?->email ?: '—' }}
        </p>
        <p class="muted">
            {{ __('admin.visitors.ip') }}: {{ $visit->ip ?: '—' }}
            @if ($visit->placeLabel() !== '') · {{ $visit->placeLabel() }} @endif
            · {{ trim(($visit->browser ?: '').' '.($visit->browser_version ?: '')) ?: '—' }}
            · {{ trim(($visit->os ?: '').' '.($visit->os_version ?: '')) ?: '—' }}
            · {{ $pages->reverse()->first(fn ($page) => filled($page->screen))?->screen ?: '—' }}
        </p>

        <table class="admin-compact">
            <thead>
                <tr>
                    <th>{{ __('admin.visitors.arrived') }}</th>
                    <th>{{ __('admin.visitors.left') }}</th>
                    <th>{{ __('admin.visitors.duration') }}</th>
                    <th>{{ __('admin.visitors.previous') }}</th>
                    <th>{{ __('admin.visitors.page') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pages as $page)
                    <tr>
                        <td>{{ $page->arrived_at?->timezone('Europe/Budapest')->format('Y-m-d H:i:s') }}</td>
                        <td>
                            @if ($page->left_at)
                                {{ $page->left_at->timezone('Europe/Budapest')->format('Y-m-d H:i:s') }}
                            @else
                                <span class="muted">{{ __('admin.visitors.open') }}</span>
                            @endif
                        </td>
                        <td>{{ $page->durationLabel() ?: '—' }}</td>
                        <td>{{ $page->from_path ? \App\Support\VisitorPageLabel::name($page->from_path) : '—' }}</td>
                        <td>
                            <a href="{{ $page->url }}">{{ \App\Support\VisitorPageLabel::name($page->path) }}</a>
                            <div class="muted">{{ $page->url }}</div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </main>
@endsection
