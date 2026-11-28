<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Final assessment exam.
 *  - Questions: `questions_per_topic` random questions from EVERY topic quiz, in random order.
 *  - Time limit is enforced on the server: answers sent after the limit (+60 s grace) are not accepted.
 *  - Per-topic scores are saved; every topic scored below the passing mark gets a follow-up recommendation
 *    ("Analyze Missed Topics" -> "Recommend Follow-Up Training" in the system flow).
 *  - Passing issues the Security Awareness Program certificate.
 */
class ExamService
{
    public function __construct(
        private RecommendationService $recommendations,
        private CertificateService $certificates,
    ) {}

    /** The attempt the learner can still answer, if any (expired ones are closed first). */
    public function inProgressAttempt(User $user): ?ExamAttempt
    {
        $this->closeExpiredAttempts($user);

        return $user->examAttempts()->whereNull('submitted_at')->latest('id')->first();
    }

    /** Start a new attempt, or resume the one already in progress. */
    public function start(User $user, Exam $exam): ExamAttempt
    {
        if ($attempt = $this->inProgressAttempt($user)) {
            return $attempt;
        }

        $questionIds = Topic::has('quiz')->with('quiz.questions:id,quiz_id')->orderBy('id')->get()
            ->flatMap(fn (Topic $topic) => $topic->quiz->questions->shuffle()->take($exam->questions_per_topic)->pluck('id'))
            ->shuffle()
            ->values();

        $attempt = DB::transaction(function () use ($user, $exam, $questionIds) {
            $attempt = $user->examAttempts()->create([
                'exam_id' => $exam->id,
                'started_at' => now(),
                'expires_at' => now()->addMinutes($exam->time_limit_minutes),
            ]);

            $attempt->answers()->createMany(
                $questionIds->map(fn ($id, $i) => ['question_id' => $id, 'position' => $i + 1])->all()
            );

            return $attempt;
        });

        ActivityLog::record('learning', 'exam.started', "Started the {$exam->title} ({$questionIds->count()} questions, {$exam->time_limit_minutes} min)", $user);

        return $attempt;
    }

    /**
     * Grade an attempt. $answers = [question_id => choice_id]. Unanswered questions count as wrong.
     * If the time limit has passed, the submitted answers are ignored (server-side timer).
     */
    public function submit(ExamAttempt $attempt, array $answers): ExamAttempt
    {
        if ($attempt->isSubmitted()) {
            return $attempt;
        }

        $late = now()->greaterThan($attempt->expires_at->copy()->addSeconds(ExamAttempt::GRACE_SECONDS));
        $attempt->load(['exam', 'user', 'answers.question.choices', 'answers.question.quiz.topic']);

        DB::transaction(function () use ($attempt, $answers, $late) {
            $byTopic = [];

            foreach ($attempt->answers as $row) {
                $choice = $late ? null : $row->question->choices->firstWhere('id', (int) ($answers[$row->question_id] ?? 0));

                $row->update(['choice_id' => $choice?->id, 'is_correct' => (bool) $choice?->is_correct]);

                $topic = $row->question->quiz->topic;
                $byTopic[$topic->id] ??= ['topic_id' => $topic->id, 'topic' => $topic->name, 'correct' => 0, 'total' => 0];
                $byTopic[$topic->id]['total']++;
                $byTopic[$topic->id]['correct'] += $row->is_correct ? 1 : 0;
            }

            $total = $attempt->answers->count();
            $correct = $attempt->answers->where('is_correct', true)->count();
            $score = $total > 0 ? (int) round($correct / $total * 100) : 0;

            $topicScores = array_values(array_map(
                fn ($t) => $t + ['score' => (int) round($t['correct'] / max(1, $t['total']) * 100)],
                $byTopic,
            ));

            $attempt->update([
                'submitted_at' => now(),
                'timed_out' => $late,
                'score' => $score,
                'passed' => $score >= $attempt->exam->passing_score,
                'topic_scores' => $topicScores,
            ]);
        });

        $user = $attempt->user;
        ActivityLog::record(
            'learning',
            'exam.submitted',
            "Final exam: {$attempt->score}% ".($attempt->passed ? 'PASSED' : 'not passed').($late ? ' (time expired)' : ''),
            $user,
            $attempt->passed ? 'info' : 'warning',
            ['score' => $attempt->score, 'attempt_id' => $attempt->id],
        );

        // Weak topics inside the exam -> follow-up training for those topics.
        foreach ($attempt->topic_scores as $row) {
            if ($row['score'] < $attempt->exam->passing_score && ($topic = Topic::find($row['topic_id']))) {
                $this->recommendations->recommend($user, $topic, "Scored {$row['score']}% on {$row['topic']} questions in the final exam");
            }
        }

        if ($attempt->passed) {
            $this->certificates->issueProgram($user, $attempt);
        }

        return $attempt;
    }

    /** Attempts left open past the time limit are graded with no answers. */
    public function closeExpiredAttempts(User $user): void
    {
        $expired = $user->examAttempts()
            ->whereNull('submitted_at')
            ->where('expires_at', '<', now()->subSeconds(ExamAttempt::GRACE_SECONDS))
            ->get();

        foreach ($expired as $attempt) {
            $this->submit($attempt, []);
        }
    }
}
