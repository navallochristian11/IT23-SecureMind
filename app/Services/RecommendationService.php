<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\InboxAttempt;
use App\Models\Lesson;
use App\Models\QuizAttempt;
use App\Models\Recommendation;
use App\Models\ScenarioAttempt;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Adaptive follow-up training (simple, rule-based - no AI).
 *
 * A recommendation is CREATED for a topic when the learner:
 *   1. scores below the quiz passing score, OR
 *   2. answers at least one quiz question wrong, OR
 *   3. chooses an unsafe option in a scenario, or misses a phishing email in the inbox simulation, OR
 *   4. scores below the exam passing score on that topic's questions in the final exam (see ExamService).
 * Only one pending recommendation per topic is kept (no duplicates).
 *
 * A recommendation is COMPLETED when the learner:
 *   a. has completed all of the topic's follow-up (review) lessons, AND
 *   b. has passed the topic quiz in a retake taken AFTER the recommendation was created.
 */
class RecommendationService
{
    /** Called after every quiz attempt. */
    public function handleQuizAttempt(QuizAttempt $attempt): void
    {
        $user = $attempt->user;
        $topic = $attempt->quiz->topic;

        // A passing retake may finish an existing recommendation (rule b).
        if ($attempt->passed && $this->completeIfFinished($user, $topic)) {
            return;
        }

        $wrong = $attempt->answers()->where('is_correct', false)->count();

        // Rules 1 and 2.
        if (! $attempt->passed || $wrong > 0) {
            $reason = "Scored {$attempt->score}% on the {$attempt->quiz->title}";
            if ($wrong > 0) {
                $reason .= " ({$wrong} wrong ".($wrong === 1 ? 'answer' : 'answers').')';
            }

            $this->recommend($user, $topic, $reason);
        }
    }

    /** Called after every scenario attempt (rule 3). */
    public function handleScenarioAttempt(ScenarioAttempt $attempt): void
    {
        if (! $attempt->is_safe) {
            $scenario = $attempt->scenario;
            $this->recommend($attempt->user, $scenario->topic, "Chose an unsafe option in the \"{$scenario->title}\" scenario");
        }
    }

    /**
     * Called after the phishing inbox simulation (rule 3 for the inbox).
     * Every phishing email the learner marked as legitimate creates a recommendation for that email's topic.
     * A failing score caused only by over-flagging legitimate emails gets a Phishing review.
     */
    public function handleInboxAttempt(InboxAttempt $attempt): void
    {
        $attempt->loadMissing(['user', 'answers.email.topic']);

        $missedByTopic = $attempt->answers
            ->filter(fn ($answer) => $answer->email && $answer->email->is_phishing && ! $answer->marked_phishing)
            ->groupBy(fn ($answer) => $answer->email->topic_id);

        foreach ($missedByTopic as $answers) {
            $count = $answers->count();
            $this->recommend(
                $attempt->user,
                $answers->first()->email->topic,
                "Missed {$count} phishing ".($count === 1 ? 'email' : 'emails').' in the Phishing Inbox Simulation',
            );
        }

        if (! $attempt->passed && $missedByTopic->isEmpty() && ($phishing = Topic::where('slug', 'phishing')->first())) {
            $this->recommend($attempt->user, $phishing, "Scored {$attempt->score}% in the Phishing Inbox Simulation");
        }
    }

    /** Called after a lesson is completed - finishing the last review lesson may complete a recommendation (rule a). */
    public function handleLessonCompleted(User $user, Lesson $lesson): void
    {
        if ($lesson->is_followup) {
            $this->completeIfFinished($user, $lesson->topic);
        }
    }

    /** Create a pending recommendation unless one already exists for this topic. */
    public function recommend(User $user, Topic $topic, string $reason): ?Recommendation
    {
        $alreadyPending = $user->recommendations()->pending()->where('topic_id', $topic->id)->exists();

        if ($alreadyPending) {
            return null;
        }

        $recommendation = $user->recommendations()->create([
            'topic_id' => $topic->id,
            'reason' => $reason,
            'status' => 'pending',
        ]);

        // Alert log: shows administrators where awareness gaps are appearing.
        ActivityLog::record('alert', 'recommendation.created', "{$topic->name} follow-up recommended: {$reason}", $user, 'warning', ['topic_id' => $topic->id]);

        return $recommendation;
    }

    /** Mark the pending recommendation as completed when rules (a) and (b) are both met. */
    public function completeIfFinished(User $user, Topic $topic): bool
    {
        $recommendation = $user->recommendations()->pending()->where('topic_id', $topic->id)->first();

        if (! $recommendation) {
            return false;
        }

        $status = $this->progressFor($recommendation);

        if ($status['lessons_done'] && $status['quiz_passed']) {
            $recommendation->update(['status' => 'completed', 'completed_at' => now()]);
            ActivityLog::record('alert', 'recommendation.completed', "{$topic->name} follow-up training completed", $user, 'info', ['topic_id' => $topic->id]);

            return true;
        }

        return false;
    }

    /**
     * Checklist shown to the learner for one recommendation.
     *
     * @return array{followup_lessons: Collection, completed_ids: array, lessons_done: bool, quiz_passed: bool}
     */
    public function progressFor(Recommendation $recommendation): array
    {
        $user = $recommendation->user;
        $topic = $recommendation->topic;

        $followupLessons = $topic->followupLessons()->get();
        $completedIds = $user->lessonCompletions()->whereIn('lesson_id', $followupLessons->pluck('id'))->pluck('lesson_id')->all();

        // The retake must happen after the recommendation was created.
        $quizPassed = ! $topic->quiz || $user->quizAttempts()
            ->where('quiz_id', $topic->quiz->id)
            ->where('passed', true)
            ->where('created_at', '>', $recommendation->created_at)
            ->exists();

        return [
            'followup_lessons' => $followupLessons,
            'completed_ids' => $completedIds,
            'lessons_done' => count($completedIds) === $followupLessons->count(),
            'quiz_passed' => $quizPassed,
        ];
    }
}
