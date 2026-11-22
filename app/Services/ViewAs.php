<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use ReflectionProperty;

class ViewAs
{
    public const SESSION_KEY = 'view_as';

    public const ADMIN = 'admin';

    public const NONAME = 'noname';

    /** @var list<string> */
    public const ROLES = ['admin', 'noname', 'user', 'pro', 'expert'];

    public function realAdmin(Request $request): ?User
    {
        $admin = $request->attributes->get('real_admin');

        return $admin instanceof User ? $admin : null;
    }

    public function selected(Request $request): string
    {
        if (! $this->realAdmin($request)) {
            return self::ADMIN;
        }

        $value = (string) $request->session()->get(self::SESSION_KEY, self::ADMIN);

        return in_array($value, self::ROLES, true) ? $value : self::ADMIN;
    }

    public function apply(Request $request): void
    {
        if ($this->guardIsLoggedOut()) {
            $this->restoreGuard();
        }

        $user = $request->user();
        if ($user instanceof User && $user->isViewAsPreview) {
            $user = User::query()->find($user->getAuthIdentifier());
            if ($user instanceof User) {
                Auth::setUser($user);
            }
        }

        if (! $user instanceof User || $user->role !== Role::Admin) {
            $request->session()->forget(self::SESSION_KEY);

            return;
        }

        $request->session()->put(Auth::guard('web')->getName(), $user->getAuthIdentifier());
        $request->attributes->set('real_admin', $user);
        $choice = (string) $request->session()->get(self::SESSION_KEY, self::ADMIN);
        if ($choice === self::NONAME || ! in_array($choice, self::ROLES, true) || $choice === self::ADMIN) {
            return;
        }

        $role = Role::tryFrom($choice);
        if ($role === null) {
            return;
        }

        $preview = clone $user;
        $preview->isViewAsPreview = true;
        $preview->role = $role;
        $preview->plan = match ($role) {
            Role::Pro => CreditService::PLAN_PREMIUM,
            Role::Expert => CreditService::PLAN_EXPERT,
            default => CreditService::PLAN_FREE,
        };
        $preview->syncOriginal();
        Auth::setUser($preview);
    }

    public function present(Request $request): void
    {
        if ($this->realAdmin($request) === null) {
            return;
        }

        if ((string) $request->session()->get(self::SESSION_KEY) !== self::NONAME) {
            return;
        }

        $this->presentAsGuest();
    }

    private function guardIsLoggedOut(): bool
    {
        $guard = Auth::guard('web');

        return (bool) (new ReflectionProperty($guard, 'loggedOut'))->getValue($guard);
    }

    public function presentAsGuest(): void
    {
        $guard = Auth::guard('web');
        (new ReflectionProperty($guard, 'loggedOut'))->setValue($guard, true);
    }

    public function restoreGuard(): void
    {
        $guard = Auth::guard('web');
        (new ReflectionProperty($guard, 'loggedOut'))->setValue($guard, false);
        (new ReflectionProperty($guard, 'user'))->setValue($guard, null);
    }
}
