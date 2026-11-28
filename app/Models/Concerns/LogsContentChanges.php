<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Illuminate\Support\Str;

/**
 * Records who created, changed or deleted training content (admin category of the activity log).
 * Lesson from the 2020 Twitter case: monitor how internal tools are used.
 * Only changes made by a logged-in user are logged (seeders and console commands are skipped).
 */
trait LogsContentChanges
{
    public static function bootLogsContentChanges(): void
    {
        foreach (['created' => 'created', 'updated' => 'updated', 'deleted' => 'deleted'] as $event => $verb) {
            static::$event(function ($model) use ($verb) {
                if (! auth()->check()) {
                    return;
                }
                if ($verb === 'updated' && ! $model->wasChanged()) {
                    return;
                }

                $type = Str::of(class_basename($model))->snake(' ')->toString();
                ActivityLog::record(
                    'admin',
                    "content.{$verb}",
                    ucfirst($verb)." {$type} \"".Str::limit($model->activityLabel(), 80).'"',
                    severity: $verb === 'deleted' ? 'warning' : 'info',
                    properties: ['model' => class_basename($model), 'id' => $model->getKey()],
                );
            });
        }
    }

    /** Human-readable name of the record for the log. */
    public function activityLabel(): string
    {
        return (string) ($this->title ?? $this->name ?? $this->subject ?? $this->question_text ?? ('#'.$this->getKey()));
    }
}
