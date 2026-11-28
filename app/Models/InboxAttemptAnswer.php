<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InboxAttemptAnswer extends Model
{
    public $timestamps = false;

    protected $fillable = ['inbox_attempt_id', 'inbox_email_id', 'marked_phishing', 'is_correct'];

    protected function casts(): array
    {
        return ['marked_phishing' => 'boolean', 'is_correct' => 'boolean'];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(InboxAttempt::class, 'inbox_attempt_id');
    }

    public function email(): BelongsTo
    {
        return $this->belongsTo(InboxEmail::class, 'inbox_email_id');
    }
}
