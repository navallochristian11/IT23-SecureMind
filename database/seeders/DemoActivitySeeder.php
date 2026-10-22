<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Department;
use App\Models\Topic;
use App\Models\User;
use App\Services\TrainingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Sample assignments and learner activity over the last ~8 weeks so dashboards,
 * monitoring and reports are not empty. Activity is recorded through TrainingService,
 * so the RecommendationService rules are applied exactly as in real use.
 * mt_srand() makes the "random" data the same every time you reseed.
 */
class DemoActivitySeeder extends Seeder
{
    public function run(TrainingService $training): void
    {
        mt_srand(7);
        $realNow = now()->copy(); // now() is "frozen" by at() below, so remember the real time

        $trainer = User::where('role', 'trainer')->first();
        $topics = Topic::with(['regularLessons', 'followupLessons', 'quiz.questions.choices', 'scenarios.options'])->orderBy('id')->get()->keyBy('slug');
        $dept = Department::pluck('id', 'name');

        // ---------- Assignments ----------
        $assignments = [
            ['phishing', 'College of Computer Studies', 14],
            ['phishing', 'Finance Office', 7],
            ['social-engineering', 'College of Education', 10],
            ['unsafe-downloads', 'College of Business', 21],
            ['weak-authentication', "Registrar's Office", 30],
        ];
        foreach ($assignments as [$slug, $department, $dueInDays]) {
            Assignment::create([
                'topic_id' => $topics[$slug]->id,
                'assigned_by' => $trainer->id,
                'department_id' => $dept[$department],
                'due_date' => now()->addDays($dueInDays)->toDateString(),
            ]);
        }

        // ---------- Learner activity ----------
        // "skill" = chance of answering correctly / choosing the safe option.
        $skills = [
            'maria.santos@securemind.test' => 0.95,
            'paolo.mendoza@securemind.test' => 0.85,
            'jose.reyes@securemind.test' => 0.55,
            'liza.fernandez@securemind.test' => 0.5,
            'ana.garcia@securemind.test' => 0.8,
            'carlo.ramos@securemind.test' => 0.7,
            'mark.villanueva@securemind.test' => 0.6,
            'kristine.bautista@securemind.test' => 0.75,
            'grace.aquino@securemind.test' => 0.65,
        ];

        foreach ($skills as $email => $skill) {
            $user = User::where('email', $email)->first();
            $clock = $realNow->copy()->subDays(mt_rand(28, 50))->setTime(mt_rand(8, 16), mt_rand(0, 59));

            foreach ($topics as $topic) {
                if (mt_rand(1, 100) > 80) {
                    continue; // some learners have not started every topic yet
                }

                // Lessons (some learners stop before finishing all of them)
                $lessonsToDo = mt_rand(1, 100) <= 75 ? $topic->regularLessons->count() : mt_rand(1, 2);
                foreach ($topic->regularLessons->take($lessonsToDo) as $lesson) {
                    $this->at($clock->addMinutes(mt_rand(10, 90)), fn () => $training->completeLesson($user, $lesson));
                }

                // Quiz attempt
                $attempt = $this->at($clock->addMinutes(mt_rand(5, 60)), fn () => $training->submitQuiz($user, $topic->quiz, $this->answers($topic, $skill)));

                // Scenarios
                foreach ($topic->scenarios as $scenario) {
                    $this->at($clock->addMinutes(mt_rand(5, 40)), fn () => $training->answerScenario($user, $scenario, $this->pickOption($scenario, $skill)));
                }

                // Many learners follow up: review lesson + retake (with a better chance after reviewing).
                $pending = $user->recommendations()->pending()->where('topic_id', $topic->id)->exists();
                if ($pending && mt_rand(1, 100) <= 65) {
                    $clock->addDays(mt_rand(1, 3));
                    foreach ($topic->followupLessons as $lesson) {
                        $this->at($clock->addMinutes(mt_rand(10, 60)), fn () => $training->completeLesson($user, $lesson));
                    }
                    $this->at($clock->addMinutes(mt_rand(10, 60)), fn () => $training->submitQuiz($user, $topic->quiz, $this->answers($topic, min(0.97, $skill + 0.25))));
                }

                $clock->addDays(mt_rand(1, 5))->setTime(mt_rand(8, 17), mt_rand(0, 59));
                if ($clock->greaterThan($realNow)) {
                    $clock = $realNow->copy()->subHours(mt_rand(2, 48));
                }
            }
        }

        Carbon::setTestNow(); // back to the real time
    }

    /** Run an action as if it happened at the given time (so timestamps look realistic). */
    private function at(Carbon $time, callable $action): mixed
    {
        Carbon::setTestNow($time->copy());

        return $action();
    }

    /** Build quiz answers: correct with probability $skill, otherwise a random wrong choice. */
    private function answers(Topic $topic, float $skill): array
    {
        $answers = [];
        foreach ($topic->quiz->questions as $question) {
            $correct = $question->choices->firstWhere('is_correct', true);
            $wrong = $question->choices->where('is_correct', false)->values();
            $answers[$question->id] = $this->chance($skill) ? $correct->id : $wrong[mt_rand(0, $wrong->count() - 1)]->id;
        }

        return $answers;
    }

    private function pickOption($scenario, float $skill)
    {
        $pool = $scenario->options->where('is_safe', $this->chance($skill))->values();
        $pool = $pool->isEmpty() ? $scenario->options->values() : $pool;

        return $pool[mt_rand(0, $pool->count() - 1)];
    }

    private function chance(float $probability): bool
    {
        return mt_rand(1, 1000) <= $probability * 1000;
    }
}
