<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Template;
use App\Models\User;
use App\Services\CreditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private readonly CreditService $credits) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('email', 'like', "%{$q}%")
                        ->orWhere('name', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(['role' => Role::User]),
            'templates' => Template::query()->orderBy('name')->get(),
            'roles' => Role::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        User::query()->create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('admin.users.saved'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'templates' => Template::query()->orderBy('name')->get(),
            'roles' => Role::cases(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validated($request, $user);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->fill($validated);
        $user->save();

        return redirect()
            ->route('admin.users.edit', $user)
            ->with('status', __('admin.users.saved'));
    }

    public function grantCredits(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:100000'],
        ]);

        $this->credits->grant($user, (int) $data['amount']);

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('admin.users.credits_granted', [
                'name' => $user->name,
                'amount' => (int) $data['amount'],
            ]));
    }

    public function toggleBan(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()?->id) {
            return redirect()
                ->route('admin.users.index')
                ->withErrors(['user' => __('admin.users.ban_self')]);
        }

        $user->banned_at = $user->isBanned() ? null : now();
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('status', $user->isBanned()
                ? __('admin.users.banned', ['name' => $user->name])
                : __('admin.users.unbanned', ['name' => $user->name]));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'password' => [
                $user ? 'nullable' : 'required',
                'string',
                Password::defaults(),
            ],
            'role' => ['required', Rule::enum(Role::class)],
            'template_id' => ['nullable', 'integer', 'exists:templates,id'],
            'plan_months' => ['nullable', 'integer', Rule::in([1, 3, 12])],
            'plan_started_at' => ['nullable', 'date'],
            'plan_expires_at' => ['nullable', 'date'],
        ]);

        $role = Role::from($data['role']);
        if (in_array($role, [Role::Pro, Role::Expert], true)) {
            $request->validate([
                'plan_months' => ['required', 'integer', Rule::in([1, 3, 12])],
                'plan_started_at' => ['required', 'date'],
                'plan_expires_at' => ['required', 'date', 'after_or_equal:plan_started_at'],
            ]);
            $data['plan'] = $role === Role::Pro ? CreditService::PLAN_PREMIUM : CreditService::PLAN_EXPERT;
            $data['plan_months'] = (int) $request->input('plan_months');
            $data['plan_started_at'] = Carbon::parse((string) $request->input('plan_started_at'))->startOfDay();
            $data['plan_expires_at'] = Carbon::parse((string) $request->input('plan_expires_at'))->endOfDay();
        } elseif ($role === Role::User) {
            $data['plan'] = CreditService::PLAN_FREE;
            $data['plan_months'] = null;
            $data['plan_started_at'] = null;
            $data['plan_expires_at'] = null;
        } else {
            unset($data['plan_months'], $data['plan_started_at'], $data['plan_expires_at']);
        }

        return $data;
    }
}
