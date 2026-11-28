<?php

namespace App\Models;

use App\Models\Concerns\LogsContentChanges;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assignment extends Model
{
    use LogsContentChanges;

    protected $fillable = ['topic_id', 'assigned_by', 'department_id', 'user_id', 'due_date'];

    protected function casts(): array
    {
        return ['due_date' => 'date'];
    }

    /** Assignments that apply to a user: given to them directly or to their department. */
    public function scopeForUser(Builder $query, User $user): Builder
    {
        return $query->where(function (Builder $q) use ($user) {
            $q->where('user_id', $user->id);

            if ($user->department_id) {
                $q->orWhere('department_id', $user->department_id);
            }
        });
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activityLabel(): string
    {
        return ($this->topic?->name ?? 'Topic').' for '.$this->targetLabel();
    }

    /** "College of Business" or "Juan Dela Cruz" - whoever received the assignment. */
    public function targetLabel(): string
    {
        return $this->user?->name ?? $this->department?->name ?? '-';
    }
}
