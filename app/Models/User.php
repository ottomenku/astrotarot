<?php

namespace App\Models;

use App\Enums\Role;
use App\Services\CreditService;
use App\Services\FeatureAccessService;
use App\Support\FeatureCatalog;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'birth_at',
        'birth_country',
        'birth_city',
        'birth_latitude',
        'birth_longitude',
        'residence_country',
        'residence_city',
        'residence_latitude',
        'residence_longitude',
        'gender',
        'introduction',
        'email',
        'provisional_at',
        'password',
        'provider',
        'provider_id',
        'role',
        'credits',
        'plan',
        'last_daily_credit_at',
        'last_monthly_credit_at',
        'plan_started_at',
        'plan_expires_at',
        'plan_months',
        'template_id',
        'terms_accepted_at',
        'privacy_accepted_at',
        'banned_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'provisional_at' => 'datetime',
            'birth_at' => 'datetime',
            'birth_latitude' => 'decimal:6',
            'birth_longitude' => 'decimal:6',
            'residence_latitude' => 'decimal:6',
            'residence_longitude' => 'decimal:6',
            'password' => 'hashed',
            'role' => Role::class,
            'credits' => 'integer',
            'last_daily_credit_at' => 'datetime',
            'last_monthly_credit_at' => 'datetime',
            'plan_started_at' => 'datetime',
            'plan_expires_at' => 'datetime',
            'plan_months' => 'integer',
            'terms_accepted_at' => 'datetime',
            'privacy_accepted_at' => 'datetime',
            'anonymized_at' => 'datetime',
            'banned_at' => 'datetime',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function readingLogs(): HasMany
    {
        return $this->hasMany(ReadingLog::class);
    }

    public function readingSessions(): HasMany
    {
        return $this->hasMany(ReadingSession::class);
    }

    public function readingShares(): HasMany
    {
        return $this->hasMany(ReadingShare::class);
    }

    public function creditRequests(): HasMany
    {
        return $this->hasMany(CreditRequest::class);
    }

    public function dataDeletionRequests(): HasMany
    {
        return $this->hasMany(DataDeletionRequest::class);
    }

    public function packPreferences(): HasMany
    {
        return $this->hasMany(UserPackPreference::class);
    }

    public function birthProfiles(): HasMany
    {
        return $this->hasMany(BirthProfile::class);
    }

    public function spreadPreference(): HasOne
    {
        return $this->hasOne(UserSpreadPreference::class);
    }

    public bool $isViewAsPreview = false;

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    public function save(array $options = [])
    {
        if ($this->isViewAsPreview) {
            $this->syncOriginal();

            return true;
        }

        return parent::save($options);
    }

    public function delete()
    {
        if ($this->isViewAsPreview) {
            return true;
        }

        return parent::delete();
    }

    public function isBanned(): bool
    {
        return $this->banned_at !== null;
    }

    public function isProvisional(): bool
    {
        return $this->provisional_at !== null;
    }

    public function planKey(): string
    {
        $plan = $this->plan ?: 'free';
        if (! in_array($plan, [CreditService::PLAN_PREMIUM, CreditService::PLAN_EXPERT], true)) {
            return CreditService::PLAN_FREE;
        }
        if ($this->plan_started_at !== null && $this->plan_started_at->isFuture()) {
            return CreditService::PLAN_FREE;
        }
        if ($this->plan_expires_at !== null && $this->plan_expires_at->isPast()) {
            return CreditService::PLAN_FREE;
        }

        return $plan;
    }

    public function usesPasswordLogin(): bool
    {
        if (in_array($this->provider, ['google', 'facebook'], true)) {
            return false;
        }

        return filled($this->password);
    }

    public function isPremiumOrAbove(): bool
    {
        $features = app(FeatureAccessService::class);

        return $features->can($this, FeatureCatalog::HISTORY)
            || $features->can($this, FeatureCatalog::PDF);
    }
}
