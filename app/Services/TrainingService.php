<?php

namespace App\Services;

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
 * Records learner activity (lessons, quizzes, scenarios) and then asks the
 * RecommendationService whether follow-up training is needed.
 * Used by the learner controllers AND by the demo data seeder, so both follow the same rules.
 */
class TrainingService
{
    public function __construct(private RecommendationService $recommendations)
    {
    }

    /** Mark a lesson as complete (only once per learner). */
    public function completeLesson(User $user, Lesson $lesson): LessonCompletion
    {
        $completion = LessonCompletion::firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['completed_at' => now()],
        );

        if ($completion->wasRecentlyCreated) {
            $this->recommendations->handleLessonCompleted($user, $lesson);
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
                $isCorrect = $choice?->is_correct ?? false;
                $correct += $isCorrect ? 1 : 0;

                $rows[] = ['question_id' => $question->id, 'choice_id' => $choice->id, 'is_correct' => $isCorrect];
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

        $this->recommendations->handleQuizAttempt($attempt);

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

        $this->recommendations->handleScenarioAttempt($attempt);

        return $attempt;
    }
}
