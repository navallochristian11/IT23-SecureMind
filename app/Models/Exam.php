<?php

namespace App\Models;

use App\Models\Concerns\LogsContentChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** The final assessment exam (questions are drawn at random from every topic quiz). */
class Exam extends Model
{
    use LogsContentChanges;

    protected $fillable = ['title', 'description', 'questions_per_topic', 'passing_score', 'time_limit_minutes', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /** The exam currently offered to learners. */
    public static function current(): ?self
    {
        return static::where('is_active', true)->orderBy('id')->first();
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class);
    }
}
