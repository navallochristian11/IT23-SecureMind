<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InboxAttempt extends Model
{
    protected $fillable = ['user_id', 'score', 'correct_count', 'total', 'missed_phishing', 'passed'];

    protected function casts(): array
    {
        return ['passed' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(InboxAttemptAnswer::class);
    }
}
