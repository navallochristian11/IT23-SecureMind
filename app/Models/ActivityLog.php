<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Security and activity log (the "System Activity Logs" and "Alert Logs" of the proposal).
 *
 *   security - logins, failed logins, lockouts, blocked access (403), password changes
 *   learning - lessons completed, quiz / scenario / inbox / exam results, certificates
 *   alert    - follow-up training recommendations created or completed
 *   admin    - user management and training-content changes made by admins and trainers
 *
 * Passwords, OTPs and the text typed in the password exercise are NEVER logged.
 */
class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    public const CATEGORIES = [
        'security' => 'Security',
        'learning' => 'Learning activity',
        'alert' => 'Training alerts',
        'admin' => 'Administration',
    ];

    public const SEVERITIES = ['info' => 'Info', 'warning' => 'Warning', 'danger' => 'Critical'];

    protected $fillable = ['user_id', 'category', 'event', 'severity', 'description', 'ip_address', 'user_agent', 'properties'];

    protected function casts(): array
    {
        return ['properties' => 'array', 'created_at' => 'datetime'];
    }

    /**
     * Write one log entry. The user defaults to whoever is logged in.
     * IP address and browser are taken from the current web request (not from seeders/console commands).
     */
    public static function record(string $category, string $event, string $description, ?User $user = null, string $severity = 'info', array $properties = []): self
    {
        $fromWeb = ! app()->runningInConsole() || app()->runningUnitTests();
        $request = $fromWeb ? request() : null;

        return static::create([
            'user_id' => $user?->id ?? auth()->id(),
            'category' => $category,
            'event' => $event,
            'severity' => $severity,
            'description' => Str::limit($description, 495),
            'ip_address' => $request?->ip(),
            'user_agent' => $request ? Str::limit((string) $request->userAgent(), 250) : null,
            'properties' => $properties ?: null,
        ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function severityBadge(): string
    {
        return ['info' => 'text-bg-light border', 'warning' => 'text-bg-warning', 'danger' => 'text-bg-danger'][$this->severity] ?? 'text-bg-light';
    }

    public function categoryIcon(): string
    {
        return ['security' => 'bi-shield-lock', 'learning' => 'bi-mortarboard', 'alert' => 'bi-lightbulb', 'admin' => 'bi-gear'][$this->category] ?? 'bi-dot';
    }

    /** Short browser description from the user agent ("Chrome on Windows"). */
    public function deviceLabel(): string
    {
        $ua = (string) $this->user_agent;
        if ($ua === '') {
            return '-';
        }

        $browser = match (true) {
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'OPR/') => 'Opera',
            str_contains($ua, 'Chrome/') => 'Chrome',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Safari/') => 'Safari',
            default => 'Browser',
        };
        $os = match (true) {
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'iPhone'), str_contains($ua, 'iPad') => 'iOS',
            str_contains($ua, 'Mac OS') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'unknown OS',
        };

        return "{$browser} on {$os}";
    }
}
