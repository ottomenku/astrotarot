@if ($realAdmin ?? null)
    <div class="view-as">
        @if (!empty($withAdminLink))
            <a class="view-as-admin" href="{{ route('admin.ephemeris.index') }}">Admin</a>
        @endif
        <form method="POST" action="{{ route('view-as') }}" class="view-as-switch">
            @csrf
            <label>
                <span class="sr-only">{{ __('messages.view_as') }}</span>
                <select name="view_as" onchange="this.form.submit()">
                    <option value="admin" @selected(($viewAsRole ?? 'admin') === 'admin')>Admin</option>
                    <option value="noname" @selected(($viewAsRole ?? '') === 'noname')>Noname</option>
                    <option value="user" @selected(($viewAsRole ?? '') === 'user')>Base</option>
                    <option value="pro" @selected(($viewAsRole ?? '') === 'pro')>Pro</option>
                    <option value="expert" @selected(($viewAsRole ?? '') === 'expert')>Expert</option>
                    <option value="logout">{{ __('messages.logout') }}</option>
                </select>
            </label>
        </form>
    </div>
@endif
