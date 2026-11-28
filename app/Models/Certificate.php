<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * An issued certificate. "topic" = one topic completed (all lessons + passed quiz),
 * "program" = the final assessment exam passed after completing every topic.
 * The random code is printed on the PDF (with a QR code) and checked on the public /verify page.
 */
class Certificate extends Model
{
    protected $fillable = ['user_id', 'type', 'topic_id', 'exam_attempt_id', 'code', 'score', 'issued_at', 'revoked_at'];

    protected function casts(): array
    {
        return ['issued_at' => 'datetime', 'revoked_at' => 'datetime'];
    }

    /** Unguessable code such as SM-7K2Q-9XH4-PL3M (no 0/O or 1/I to avoid typos). */
    public static function generateCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $chars = '';
            for ($i = 0; $i < 12; $i++) {
                $chars .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $code = 'SM-'.implode('-', str_split($chars, 4));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    /** Normalize what a visitor typed on the verify page ("sm 7k2q9xh4pl3m" -> "SM-7K2Q-9XH4-PL3M"). */
    public static function normalizeCode(string $input): string
    {
        $chars = preg_replace('/[^A-Z0-9]/', '', Str::upper($input));
        $chars = str_starts_with($chars, 'SM') ? substr($chars, 2) : $chars;

        return strlen($chars) === 12 ? 'SM-'.implode('-', str_split($chars, 4)) : '';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function examAttempt(): BelongsTo
    {
        return $this->belongsTo(ExamAttempt::class);
    }

    public function isProgram(): bool
    {
        return $this->type === 'program';
    }

    public function isValid(): bool
    {
        return $this->revoked_at === null;
    }

    public function title(): string
    {
        return $this->isProgram() ? 'Security Awareness Program' : ($this->topic?->name ?? 'Topic');
    }

    public function verifyUrl(): string
    {
        return route('certificates.verify', $this->code);
    }
}
