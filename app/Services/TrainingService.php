<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\InboxAttempt;
use App\Models\InboxEmail;
use App\Models\Lesson;
use App\Models\LessonCompletion;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Scenario;
use App\Models\ScenarioAttempt;
use App\Models\ScenarioOption;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Records learner activity (lessons, quizzes, scenarios, the phishing inbox) and then asks the
 * RecommendationService whether follow-up training is needed. Every result is also written to the
 * activity log, and a topic certificate is issued as soon as it is earned.
 * Used by the learner controllers AND by the demo data seeder, so both follow the same rules.
 */
class TrainingService
{
    /** Passing score of the phishing inbox simulation (same as the default quiz passing score). */
    public const INBOX_PASSING_SCORE = 70;

    public function __construct(
        private RecommendationService $recommendations,
        private CertificateService $certificates,
    ) {}

    /** Mark a lesson as complete (only once per learner). */
    public function completeLesson(User $user, Lesson $lesson): LessonCompletion
    {
        $completion = LessonCompletion::firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['completed_at' => now()],
        );

        if ($completion->wasRecentlyCreated) {
            ActivityLog::record('learning', 'lesson.completed', "Completed lesson \"{$lesson->title}\" ({$lesson->topic->name})", $user);
            $this->recommendations->handleLessonCompleted($user, $lesson);

            if (! $lesson->is_followup) {
                $this->certificates->issueTopicIfEarned($user, $lesson->topic);
            }
        }

        return $completion;
    }

    /**
     * Grade a quiz: score = correct answers / total questions x 100.
     *
     * @param  array<int, int>  $answers  question_id => choice_id (already validated)
     */
    public function submitQuiz(User $user, Quiz $quiz, array $answers): QuizAttempt
    {
        $questions = $quiz->questions()->with('choices')->get();

        $attempt = DB::transaction(function () use ($user, $quiz, $questions, $answers) {
            $correct = 0;
            $rows = [];

            foreach ($questions as $question) {
                $choice = $question->choices->firstWhere('id', (int) ($answers[$question->id] ?? 0));
                if (! $choice) {
                    continue; // only possible if a question was added after the form was validated
                }

                $correct += $choice->is_correct ? 1 : 0;
                $rows[] = ['question_id' => $question->id, 'choice_id' => $choice->id, 'is_correct' => $choice->is_correct];
            }

            $score = $questions->count() > 0 ? (int) round($correct / $questions->count() * 100) : 0;

            $attempt = QuizAttempt::create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'score' => $score,
                'passed' => $score >= $quiz->passing_score,
            ]);

            $attempt->answers()->createMany($rows);

            return $attempt;
        });

        ActivityLog::record(
            'learning',
            'quiz.submitted',
            "{$quiz->title}: {$attempt->score}% ".($attempt->passed ? 'passed' : 'not passed'),
            $user,
            $attempt->passed ? 'info' : 'warning',
            ['score' => $attempt->score, 'quiz_id' => $quiz->id],
        );

        $this->recommendations->handleQuizAttempt($attempt);

        if ($attempt->passed) {
            $this->certificates->issueTopicIfEarned($user, $quiz->topic);
        }

        return $attempt;
    }

    /** Save the learner's choice in a simulated scenario. */
    public function answerScenario(User $user, Scenario $scenario, ScenarioOption $option): ScenarioAttempt
    {
        $attempt = ScenarioAttempt::create([
            'user_id' => $user->id,
            'scenario_id' => $scenario->id,
            'scenario_option_id' => $option->id,
            'is_safe' => $option->is_safe,
        ]);

        ActivityLog::record(
            'learning',
            'scenario.answered',
            "Scenario \"{$scenario->title}\": ".($option->is_safe ? 'safe choice' : 'UNSAFE choice'),
            $user,
            $option->is_safe ? 'info' : 'warning',
        );

        $this->recommendations->handleScenarioAttempt($attempt);

        return $attempt;
    }

    /**
     * Grade the phishing inbox simulation.
     *
     * @param  array<int, string>  $verdicts  inbox_email_id => 'phishing' | 'legitimate' (already validated)
     */
    public function submitInbox(User $user, array $verdicts): InboxAttempt
    {
        $emails = InboxEmail::orderBy('order')->orderBy('id')->get();

        $attempt = DB::transaction(function () use ($user, $emails, $verdicts) {
            $rows = $emails->map(function (InboxEmail $email) use ($verdicts) {
                $markedPhishing = ($verdicts[$email->id] ?? null) === 'phishing';

                return [
                    'inbox_email_id' => $email->id,
                    'marked_phishing' => $markedPhishing,
                    'is_correct' => $markedPhishing === $email->is_phishing,
                    'missed' => $email->is_phishing && ! $markedPhishing,
                ];
            });

            $correct = $rows->where('is_correct', true)->count();
            $score = $emails->count() ? (int) round($correct / $emails->count() * 100) : 0;

            $attempt = InboxAttempt::create([
                'user_id' => $user->id,
                'score' => $score,
                'correct_count' => $correct,
                'total' => $emails->count(),
                'missed_phishing' => $rows->where('missed', true)->count(),
                'passed' => $score >= self::INBOX_PASSING_SCORE,
            ]);

            $attempt->answers()->createMany($rows->map(fn ($r) => collect($r)->except('missed')->all())->all());

            return $attempt;
        });

        ActivityLog::record(
            'learning',
            'inbox.submitted',
            "Phishing inbox: {$attempt->correct_count}/{$attempt->total} correct ({$attempt->score}%), {$attempt->missed_phishing} phishing email(s) missed",
            $user,
            $attempt->missed_phishing > 0 ? 'warning' : 'info',
            ['score' => $attempt->score],
        );

        $this->recommendations->handleInboxAttempt($attempt);

        return $attempt;
    }
}
