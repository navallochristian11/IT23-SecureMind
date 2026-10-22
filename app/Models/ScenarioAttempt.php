<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScenarioAttempt extends Model
{
    protected $fillable = ['user_id', 'scenario_id', 'scenario_option_id', 'is_safe'];

    protected function casts(): array
    {
        return ['is_safe' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scenario(): BelongsTo
    {
        return $this->belongsTo(Scenario::class);
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(ScenarioOption::class, 'scenario_option_id');
    }
}
