@extends('layouts.app')

@section('content')
    @include('admin.partials.nav')

    <main class="card" style="max-width:640px">
        <h1>{{ $user->exists ? __('admin.users.edit') : __('admin.users.create') }}</h1>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <div class="field">
                <label for="name">{{ __('admin.users.name') }}</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="field">
                <label for="email">{{ __('admin.users.email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="field">
                <label for="password">{{ __('admin.users.password') }}</label>
                <input id="password" type="password" name="password" @required(! $user->exists)>
            </div>
            <div class="field">
                <label for="role">{{ __('admin.users.role') }}</label>
                <select id="role" name="role" data-member-role required>
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}" @selected(old('role', $user->role?->value) === $role->value)>{{ $role->label() }}</option>
                    @endforeach
                </select>
            </div>
            <fieldset class="field" data-plan-term hidden style="border:0;padding:0;margin:0 0 1rem">
                <legend style="font-weight:600;margin-bottom:.35rem">{{ __('admin.users.plan_term') }}</legend>
                <p class="muted">{{ __('admin.users.plan_term_hint') }}</p>
                <div class="field">
                    <label for="plan_months">{{ __('admin.users.plan_months') }}</label>
                    <select id="plan_months" name="plan_months" data-plan-months>
                        @foreach ([1, 3, 12] as $months)
                            <option value="{{ $months }}" @selected((string) old('plan_months', $user->plan_months) === (string) $months)>{{ __('admin.users.plan_month_'.$months) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="field">
                        <label for="plan_started_at">{{ __('admin.users.plan_started_at') }}</label>
                        <input id="plan_started_at" name="plan_started_at" type="date" data-plan-start value="{{ old('plan_started_at', $user->plan_started_at?->format('Y-m-d')) }}">
                    </div>
                    <div class="field">
                        <label for="plan_expires_at">{{ __('admin.users.plan_expires_at') }}</label>
                        <input id="plan_expires_at" name="plan_expires_at" type="date" data-plan-end value="{{ old('plan_expires_at', $user->plan_expires_at?->format('Y-m-d')) }}">
                    </div>
                </div>
            </fieldset>
            <div class="field">
                <label for="template_id">{{ __('admin.users.template') }}</label>
                <select id="template_id" name="template_id">
                    <option value="">{{ __('admin.users.none') }}</option>
                    @foreach ($templates as $template)
                        <option value="{{ $template->id }}" @selected((string) old('template_id', $user->template_id) === (string) $template->id)>{{ $template->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit">{{ __('admin.users.save') }}</button>
        </form>
    </main>
    <script>
        (() => {
            const role = document.querySelector('[data-member-role]');
            const term = document.querySelector('[data-plan-term]');
            const months = document.querySelector('[data-plan-months]');
            const start = document.querySelector('[data-plan-start]');
            const end = document.querySelector('[data-plan-end]');
            const paid = () => role?.value === 'pro' || role?.value === 'expert';
            const sync = () => {
                if (term) term.hidden = !paid();
            };
            const fillEnd = () => {
                if (!paid() || !start?.value || !months?.value || !end) return;
                const date = new Date(`${start.value}T00:00:00`);
                if (Number.isNaN(date.getTime())) return;
                date.setMonth(date.getMonth() + Number(months.value));
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                end.value = `${date.getFullYear()}-${month}-${day}`;
            };
            role?.addEventListener('change', () => {
                sync();
                if (paid() && start && !start.value) {
                    const today = new Date();
                    const month = String(today.getMonth() + 1).padStart(2, '0');
                    const day = String(today.getDate()).padStart(2, '0');
                    start.value = `${today.getFullYear()}-${month}-${day}`;
                }
                fillEnd();
            });
            months?.addEventListener('change', fillEnd);
            start?.addEventListener('change', fillEnd);
            sync();
        })();
    </script>
@endsection
