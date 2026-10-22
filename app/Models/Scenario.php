<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scenario extends Model
{
    public const TYPES = ['email' => 'Mock email', 'message' => 'Chat / text message', 'situation' => 'Situation'];

    protected $fillable = ['topic_id', 'title', 'scenario_type', 'setup_content'];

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
}
