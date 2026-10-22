<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScenarioOption extends Model
{
    protected $fillable = ['scenario_id', 'option_text', 'is_safe', 'feedback'];

    protected function casts(): array
    {
        return ['is_safe' => 'boolean'];
    }

    public function scenario(): BelongsTo
    {
        return $this->belongsTo(Scenario::class);
    }
}
