<?php

namespace App\Models;

use App\Models\Concerns\HasTrainingImage;
use App\Models\Concerns\LogsContentChanges;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scenario extends Model
{
    use HasTrainingImage, LogsContentChanges;

    public const TYPES = [
        'email' => 'Mock email',
        'message' => 'Chat / text message',
        'call' => 'Phone call (vishing)',
        'webpage' => 'Web page / browser',
        'situation' => 'Situation',
    ];

    public const ICONS = [
        'email' => 'bi-envelope',
        'message' => 'bi-chat-dots',
        'call' => 'bi-telephone-inbound',
        'webpage' => 'bi-window',
        'situation' => 'bi-person-exclamation',
    ];

    protected $fillable = ['topic_id', 'title', 'scenario_type', 'setup_content', 'image_path', 'image_alt'];

    /** Scenario HTML is sanitized before it is saved. */
    protected function setupContent(): Attribute
    {
        return Attribute::make(set: fn ($value) => HtmlSanitizer::clean($value));
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(ScenarioOption::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(ScenarioAttempt::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->scenario_type] ?? $this->scenario_type;
    }

    public function icon(): string
    {
        return self::ICONS[$this->scenario_type] ?? 'bi-envelope-paper';
    }
}
