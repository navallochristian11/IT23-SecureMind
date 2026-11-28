<?php

namespace App\Models;

use App\Models\Concerns\LogsContentChanges;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    use LogsContentChanges;

    protected $fillable = ['topic_id', 'title', 'content', 'order', 'is_followup'];

    protected function casts(): array
    {
        return ['is_followup' => 'boolean'];
    }

    /** Lesson HTML is sanitized before it is saved (no scripts, event handlers or javascript: links). */
    protected function content(): Attribute
    {
        return Attribute::make(set: fn ($value) => HtmlSanitizer::clean($value));
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function completions(): HasMany
    {
        return $this->hasMany(LessonCompletion::class);
    }
}
