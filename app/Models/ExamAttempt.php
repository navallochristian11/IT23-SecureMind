<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamAttempt extends Model
{
    /** Extra seconds accepted after the timer ends (slow networks / auto-submit). */
    public const GRACE_SECONDS = 60;

    protected $fillable = ['user_id', 'exam_id', 'started_at', 'expires_at', 'submitted_at', 'timed_out', 'score', 'passed', 'topic_scores'];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
            'submitted_at' => 'datetime',
            'timed_out' => 'boolean',
            'passed' => 'boolean',
            'topic_scores' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class)->orderBy('position');
    }

    public function isSubmitted(): bool
    {
        return $this->submitted_at !== null;
    }

    /** In progress = not submitted and the time limit (plus grace) has not passed. */
    public function isInProgress(): bool
    {
        return ! $this->isSubmitted() && now()->lessThanOrEqualTo($this->expires_at->copy()->addSeconds(self::GRACE_SECONDS));
    }

    public function secondsRemaining(): int
    {
        return max(0, (int) now()->diffInSeconds($this->expires_at, false));
    }

    public function durationLabel(): string
    {
        if (! $this->submitted_at) {
            return '-';
        }
        $seconds = (int) $this->started_at->diffInSeconds($this->submitted_at);

        return intdiv($seconds, 60).'m '.str_pad((string) ($seconds % 60), 2, '0', STR_PAD_LEFT).'s';
    }
}
