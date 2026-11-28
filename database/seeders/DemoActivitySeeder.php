<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\Department;
use App\Models\Exam;
use App\Models\InboxEmail;
use App\Models\Topic;
use App\Models\User;
use App\Services\ExamService;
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
    public function run(TrainingService $training, ExamService $exams): void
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

        $inboxEmails = InboxEmail::orderBy('order')->get();
        $exam = Exam::current();

        foreach ($skills as $email => $skill) {
            $user = User::where('email', $email)->first();
            $clock = $realNow->copy()->subDays(mt_rand(28, 50))->setTime(mt_rand(8, 16), mt_rand(0, 59));
            $this->signIn($user, $clock->copy()->subMinutes(5));
            $dedicated = $skill >= 0.85; // Maria and Paolo finish every topic, so the final exam has demo results

            foreach ($topics as $topic) {
                if (! $dedicated && mt_rand(1, 100) > 80) {
                    continue; // some learners have not started every topic yet
                }

                // Lessons (some learners stop before finishing all of them)
                $lessonsToDo = ($dedicated || mt_rand(1, 100) <= 75) ? $topic->regularLessons->count() : mt_rand(1, 2);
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
                if ($pending && ($dedicated || mt_rand(1, 100) <= 65)) {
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
                $this->signIn($user, $clock->copy()->subMinutes(3));
            }

            // Phishing inbox simulation (most learners try it once; weaker learners miss some phishing emails).
            // (Times are kept in the past: never later than ~30 minutes before the real "now".)
            $notFuture = fn (Carbon $time) => $time->greaterThan($realNow->copy()->subMinutes(30))
                ? $realNow->copy()->subMinutes(mt_rand(40, 120)) : $time;

            if ($inboxEmails->isNotEmpty() && mt_rand(1, 100) <= 85) {
                $verdicts = $inboxEmails->mapWithKeys(fn ($e) => [
                    $e->id => $this->chance(min(0.97, $skill + 0.1)) === $e->is_phishing ? 'phishing' : 'legitimate',
                ])->all();
                $clock = $notFuture($clock->addMinutes(mt_rand(10, 60)));
                $this->at($clock, fn () => $training->submitInbox($user, $verdicts));
            }

            // Final exam, only for learners who completed every topic (the same rule as in the portal).
            if ($exam && $user->canTakeFinalExam()) {
                $clock = $notFuture($clock->addHours(mt_rand(2, 30)));
                $attempt = $this->at($clock, fn () => $exams->start($user, $exam));
                $attempt->load('answers.question.choices');
                $answers = $attempt->answers->mapWithKeys(function ($row) use ($skill) {
                    $choices = $row->question->choices;
                    $pick = $this->chance($skill) ? $choices->firstWhere('is_correct', true) : $choices->where('is_correct', false)->values()[mt_rand(0, 2)];

                    return [$row->question_id => $pick->id];
                })->all();
                $this->at($clock->addMinutes(mt_rand(12, 26)), fn () => $exams->submit($attempt, $answers));
            }
        }

        $this->seedSecurityEvents($realNow);

        Carbon::setTestNow(); // back to the real time
    }

    /** Record a successful sign-in at the given time (security log + "last sign-in" on the account). */
    private function signIn(User $user, Carbon $time): void
    {
        $ip = '10.20.'.mt_rand(1, 40).'.'.mt_rand(2, 250);
        $this->at($time, function () use ($user, $ip) {
            $user->forceFill(['last_login_at' => now(), 'last_login_ip' => $ip])->saveQuietly();
            $this->log($user, 'security', 'login.success', "Signed in ({$user->roleLabel()})", 'info', $ip);
        });
    }

    /** A few realistic security events so the Security & Activity Logs page has something to show. */
    private function seedSecurityEvents(Carbon $realNow): void
    {
        $liza = User::where('email', 'liza.fernandez@securemind.test')->first();
        $jose = User::where('email', 'jose.reyes@securemind.test')->first();
        $admin = User::where('role', 'admin')->first();
        $outsideIp = '203.177.'.mt_rand(10, 90).'.'.mt_rand(2, 250);

        // Someone outside guesses Liza's password: 5 failures -> lockout.
        $time = $realNow->copy()->subHours(20);
        for ($i = 0; $i < 5; $i++) {
            $this->at($time->addSeconds(mt_rand(8, 25)), fn () => $this->log($liza, 'security', 'login.failed', "Failed sign-in (wrong password) for {$liza->email}", 'warning', $outsideIp));
        }
        $this->at($time->addSeconds(5), fn () => $this->log($liza, 'security', 'login.lockout', "Too many failed sign-ins for {$liza->email}: login temporarily locked", 'danger', $outsideIp));

        // Password spraying against an account that does not exist.
        $time = $realNow->copy()->subHours(9);
        foreach (['administrator@securemind.test', 'it.admin@securemind.test', 'admin@securemind.ph'] as $guess) {
            $this->at($time->addMinutes(1), fn () => $this->log(null, 'security', 'login.failed', "Failed sign-in for unknown account {$guess}", 'warning', '185.220.'.mt_rand(10, 99).'.'.mt_rand(2, 250)));
        }

        // A learner tries to open an admin page (blocked by RoleMiddleware).
        $this->at($realNow->copy()->subHours(5), fn () => $this->log($jose, 'security', 'access.denied', 'Blocked Learner from opening /admin/reports', 'warning', '10.20.7.31'));

        // Administration events: the trainer assigned training, the admin managed accounts.
        $trainer = User::where('role', 'trainer')->first();
        $time = $realNow->copy()->subDays(52)->setTime(9, 15);
        foreach (Assignment::with(['topic', 'department'])->get() as $assignment) {
            $this->at($time->addMinutes(mt_rand(2, 6)), fn () => $this->log($trainer, 'admin', 'content.created', 'Created assignment "'.$assignment->activityLabel().'"', 'info', '10.20.1.15'));
        }
        $this->at($realNow->copy()->subDays(3)->setTime(14, 5), fn () => $this->log($admin, 'admin', 'user.updated', "Updated {$liza->email}: password reset by administrator", 'info', '10.20.1.10'));
        $this->at($realNow->copy()->subDays(3)->setTime(14, 6), fn () => $this->log($admin, 'admin', 'user.updated', "Updated {$jose->email}: department changed", 'info', '10.20.1.10'));

        // The administrator signs in.
        $this->signIn($admin, $realNow->copy()->subHours(2));
    }

    private function log(?User $user, string $category, string $event, string $description, string $severity, string $ip): void
    {
        ActivityLog::create([
            'user_id' => $user?->id,
            'category' => $category,
            'event' => $event,
            'severity' => $severity,
            'description' => $description,
            'ip_address' => $ip,
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',
        ]);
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
