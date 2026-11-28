<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLES = ['admin' => 'Administrator', 'trainer' => 'Trainer', 'learner' => 'Learner'];

    protected $fillable = ['name', 'email', 'password', 'role', 'department_id', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // ---------- Role helpers ----------

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTrainer(): bool
    {
        return $this->role === 'trainer';
    }

    public function isLearner(): bool
    {
        return $this->role === 'learner';
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst($this->role);
    }

    public function scopeLearners(Builder $query): Builder
    {
        return $query->where('role', 'learner');
    }

    // ---------- Relationships ----------

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function lessonCompletions(): HasMany
    {
        return $this->hasMany(LessonCompletion::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function scenarioAttempts(): HasMany
    {
        return $this->hasMany(ScenarioAttempt::class);
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function inboxAttempts(): HasMany
    {
        return $this->hasMany(InboxAttempt::class);
    }

    public function examAttempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    // ---------- Progress helpers (used by dashboards, certificates, monitoring) ----------

    /** IDs of every lesson this user has completed. */
    public function completedLessonIds(): array
    {
        return $this->lessonCompletions()->pluck('lesson_id')->all();
    }

    /** Percent (0-100) of a topic's regular lessons this user has completed. */
    public function topicProgress(Topic $topic): int
    {
        $lessonIds = $topic->regularLessons()->pluck('id');

        if ($lessonIds->isEmpty()) {
            return 0;
        }

        $done = $this->lessonCompletions()->whereIn('lesson_id', $lessonIds)->count();

        return (int) round($done / $lessonIds->count() * 100);
    }

    /** Most recent quiz attempt for a topic (or null if the quiz was never taken). */
    public function latestQuizAttempt(Topic $topic): ?QuizAttempt
    {
        if (! $topic->quiz) {
            return null;
        }

        return $this->quizAttempts()->where('quiz_id', $topic->quiz->id)->latest('id')->first();
    }

    public function hasPassedQuiz(Topic $topic): bool
    {
        return $topic->quiz
            && $this->quizAttempts()->where('quiz_id', $topic->quiz->id)->where('passed', true)->exists();
    }

    /** A certificate is earned when all regular lessons are done AND the topic quiz is passed. */
    public function hasCompletedTopic(Topic $topic): bool
    {
        return $this->topicProgress($topic) === 100 && $this->hasPassedQuiz($topic);
    }

    /**
     * Topics that count toward the final exam (every topic that has a quiz), each with a "completed" flag.
     *
     * @return Collection<int, array{topic: Topic, completed: bool}>
     */
    public function examReadiness(): Collection
    {
        return Topic::has('quiz')->with('quiz')->orderBy('id')->get()
            ->map(fn (Topic $topic) => ['topic' => $topic, 'completed' => $this->hasCompletedTopic($topic)]);
    }

    /** The final exam unlocks after every topic is completed (all lessons + passed quiz). */
    public function canTakeFinalExam(): bool
    {
        $readiness = $this->examReadiness();

        return $readiness->isNotEmpty() && $readiness->every(fn ($row) => $row['completed']);
    }
}
