<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProvisionalUserService
{
    public function __construct(private readonly CreditService $credits) {}

    public function begin(Request $request): User
    {
        $existing = $request->user();
        if ($existing instanceof User) {
            return $existing;
        }

        $user = User::query()->create([
            'name' => 'Vendég',
            'email' => 'vendeg-'.Str::uuid().'@guest.astrotarot.invalid',
            'password' => Str::password(40),
            'role' => Role::User,
            'credits' => 0,
            'plan' => 'free',
            'provisional_at' => now(),
        ]);
        $user->forceFill([
            'name' => 'Vendég '.$user->id,
            'email' => 'vendeg+'.$user->id.'@guest.astrotarot.invalid',
        ])->save();

        $this->credits->grantSignupBonus($user);
        Auth::login($user);
        $request->session()->regenerate();

        return $user->fresh();
    }

    /**
     * @param  array{name: string, email: string, password?: string}  $data
     */
    public function claim(User $user, array $data, bool $withPassword = true): User
    {
        $fill = [
            'name' => $data['name'],
            'email' => $data['email'],
            'provisional_at' => null,
            'terms_accepted_at' => $user->terms_accepted_at ?? now(),
            'privacy_accepted_at' => $user->privacy_accepted_at ?? now(),
        ];
        if ($withPassword) {
            $fill['password'] = $data['password'];
        }
        $user->forceFill($fill)->save();

        return $user->fresh();
    }

    public function adopt(User $provisional, User $real): void
    {
        if (! $provisional->isProvisional() || $provisional->id === $real->id) {
            return;
        }

        DB::transaction(function () use ($provisional, $real) {
            $extra = (int) $provisional->credits;
            if ($extra > 0) {
                $real->increment('credits', $extra);
            }

            foreach ([
                'reading_logs',
                'reading_sessions',
                'reading_shares',
                'visitor_page_views',
                'birth_profiles',
                'credit_requests',
                'blog_posts',
                'blog_comments',
            ] as $table) {
                $this->moveUser($table, $provisional->id, $real->id, false);
            }
            $this->moveUser('user_spread_preferences', $provisional->id, $real->id, true);
            $this->moveUser('user_pack_preferences', $provisional->id, $real->id, false);
            $this->moveUser('blog_likes', $provisional->id, $real->id, false);

            if (Schema::hasTable('visitor_page_views')) {
                DB::table('visitor_page_views')
                    ->where('user_id', $real->id)
                    ->where('email', $provisional->name)
                    ->update(['email' => $real->email]);
            }

            $provisional->delete();
        });
    }

    private function moveUser(string $table, int $from, int $to, bool $onePerUser): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'user_id')) {
            return;
        }

        if ($onePerUser && DB::table($table)->where('user_id', $to)->exists()) {
            DB::table($table)->where('user_id', $from)->delete();

            return;
        }

        if ($table === 'blog_likes') {
            $taken = DB::table($table)->where('user_id', $to)->pluck('blog_post_id');
            if ($taken->isNotEmpty()) {
                DB::table($table)->where('user_id', $from)->whereIn('blog_post_id', $taken)->delete();
            }
        }

        DB::table($table)->where('user_id', $from)->update(['user_id' => $to]);
    }
}
