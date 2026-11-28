<?php

namespace App\Models;

use App\Models\Concerns\LogsContentChanges;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/** One email in the phishing inbox simulation (phishing or legitimate). */
class InboxEmail extends Model
{
    use LogsContentChanges;

    protected $fillable = [
        'topic_id', 'sender_name', 'sender_email', 'reply_to', 'subject', 'received_label',
        'body', 'attachment_name', 'is_phishing', 'explanation', 'order',
    ];

    protected function casts(): array
    {
        return ['is_phishing' => 'boolean'];
    }

    /** Email body HTML is sanitized before it is saved. */
    protected function body(): Attribute
    {
        return Attribute::make(set: fn ($value) => HtmlSanitizer::clean($value));
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(InboxAttemptAnswer::class);
    }

    /** Initials for the round avatar in the mail list. */
    public function initials(): string
    {
        $words = preg_split('/\s+/', trim(preg_replace('/[^\pL\s]/u', ' ', $this->sender_name)));

        return mb_strtoupper(mb_substr($words[0] ?? '?', 0, 1).mb_substr($words[1] ?? '', 0, 1));
    }

    /** Plain-text preview line for the message list. */
    public function preview(int $length = 90): string
    {
        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($this->body))), $length);
    }
}
