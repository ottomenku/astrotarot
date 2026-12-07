<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitorPageView extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'visit_id',
        'user_id',
        'email',
        'plan',
        'ip',
        'country',
        'region',
        'city',
        'is_bot',
        'bot_name',
        'url',
        'path',
        'referrer',
        'from_path',
        'arrived_at',
        'left_at',
        'browser',
        'browser_version',
        'os',
        'os_version',
        'screen',
        'locale',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'is_bot' => 'boolean',
            'arrived_at' => 'datetime',
            'left_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pulseToken(): string
    {
        return hash_hmac('sha256', $this->id.'|'.$this->visit_id, (string) config('app.key'));
    }

    public function placeLabel(): string
    {
        $parts = array_values(array_filter([
            $this->city,
            $this->region,
            $this->country,
        ], fn ($part) => is_string($part) && $part !== ''));

        return $parts === [] ? '' : implode(', ', $parts);
    }

    public function durationLabel(): string
    {
        if ($this->arrived_at === null || $this->left_at === null) {
            return '';
        }

        $seconds = max(0, (int) $this->arrived_at->diffInSeconds($this->left_at));
        $minute = __('admin.visitors.minute_short');
        $second = __('admin.visitors.second_short');
        if ($seconds < 60) {
            return $seconds.' '.$second;
        }

        $minutes = intdiv($seconds, 60);
        $rest = $seconds % 60;
        if ($minutes < 60) {
            return $minutes.' '.$minute.' '.$rest.' '.$second;
        }

        $hours = intdiv($minutes, 60);

        return $hours.' '.__('admin.visitors.hour_short').' '.($minutes % 60).' '.$minute;
    }
}
