<?php

namespace App\Services;

use App\Models\BlogComment;
use App\Models\BlogLike;
use App\Models\BlogPost;
use App\Models\DataDeletionRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;

class PersonalDataService
{
    public function eraseConversations(User $user): void
    {
        $user->readingSessions()->delete();
        $user->readingLogs()->delete();
        $user->readingShares()->delete();
    }

    public function requestErasure(User $user, ?string $note = null): DataDeletionRequest
    {
        if ($user->anonymized_at !== null) {
            throw new RuntimeException('already_anonymized');
        }

        $pending = $user->dataDeletionRequests()
            ->where('status', DataDeletionRequest::STATUS_PENDING)
            ->first();

        if ($pending !== null) {
            throw new RuntimeException('pending_exists');
        }

        return $user->dataDeletionRequests()->create([
            'status' => DataDeletionRequest::STATUS_PENDING,
            'note' => $note,
        ]);
    }

    public function processErasure(DataDeletionRequest $request, User $admin): void
    {
        if (! $request->isPending()) {
            throw new RuntimeException('not_pending');
        }

        $user = $request->user;
        if ($user === null) {
            throw new RuntimeException('missing_user');
        }

        DB::transaction(function () use ($request, $admin, $user) {
            $this->eraseStoredData($user);
            $this->anonymizeUser($user);

            $request->update([
                'status' => DataDeletionRequest::STATUS_PROCESSED,
                'processed_at' => now(),
                'processed_by' => $admin->id,
            ]);
        });
    }

    public function rejectErasure(DataDeletionRequest $request, User $admin): void
    {
        if (! $request->isPending()) {
            throw new RuntimeException('not_pending');
        }

        $request->update([
            'status' => DataDeletionRequest::STATUS_REJECTED,
            'processed_at' => now(),
            'processed_by' => $admin->id,
        ]);
    }

    public function eraseStoredData(User $user): void
    {
        $this->eraseConversations($user);
        $user->birthProfiles()->delete();
        $user->packPreferences()->delete();
        $user->spreadPreference()->delete();
        BlogComment::query()->where('user_id', $user->id)->delete();
        BlogLike::query()->where('user_id', $user->id)->delete();
        BlogPost::query()->where('user_id', $user->id)->update(['user_id' => null]);
    }

    public function anonymizeUser(User $user): void
    {
        if ($user->anonymized_at !== null) {
            return;
        }

        $oldEmail = (string) $user->email;

        $user->forceFill([
            'name' => 'Törölt fiók',
            'birth_at' => null,
            'birth_country' => null,
            'birth_city' => null,
            'birth_latitude' => null,
            'birth_longitude' => null,
            'residence_country' => null,
            'residence_city' => null,
            'residence_latitude' => null,
            'residence_longitude' => null,
            'gender' => null,
            'introduction' => null,
            'email' => 'deleted+'.$user->id.'-'.Str::lower(Str::random(8)).'@anonymized.invalid',
            'password' => Str::password(32),
            'provider' => null,
            'provider_id' => null,
            'remember_token' => null,
            'email_verified_at' => null,
            'template_id' => null,
            'credits' => 0,
            'plan' => 'free',
            'last_daily_credit_at' => null,
            'last_monthly_credit_at' => null,
            'plan_started_at' => null,
            'plan_expires_at' => null,
            'plan_months' => null,
            'banned_at' => null,
            'anonymized_at' => now(),
        ])->save();

        DB::table('password_reset_tokens')->where('email', $oldEmail)->delete();
        DB::table('sessions')->where('user_id', $user->id)->delete();
        if (Schema::hasTable('visitor_page_views')) {
            DB::table('visitor_page_views')
                ->where(function ($query) use ($user, $oldEmail) {
                    $query->where('user_id', $user->id)->orWhere('email', $oldEmail);
                })
                ->update([
                    'user_id' => null,
                    'email' => null,
                ]);
        }
    }
}
