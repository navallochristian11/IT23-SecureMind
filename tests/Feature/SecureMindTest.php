<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Scenario;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Checks the acceptance checklist of the SecureMind build prompt.
 * Uses the full demo seeder (php artisan migrate:fresh --seed).
 */
class SecureMindTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Load the demo data inside this test's transaction (rolled back afterwards).
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@securemind.test')->first();
    }

    private function trainer(): User
    {
        return User::where('email', 'trainer@securemind.test')->first();
    }

    private function learner(): User
    {
        return User::where('email', 'learner@securemind.test')->first();
    }

    /** Answers for a quiz: all correct, or the first $wrong questions answered wrong. */
    private function answers(Quiz $quiz, int $wrong = 0): array
    {
        $answers = [];
        foreach ($quiz->questions()->with('choices')->get() as $i => $question) {
            $choice = $i < $wrong
                ? $question->choices->firstWhere('is_correct', false)
                : $question->choices->firstWhere('is_correct', true);
            $answers[$question->id] = $choice->id;
        }

        return $answers;
    }

    // ------------------------------------------------------------------ roles

    public function test_each_role_lands_on_its_own_dashboard(): void
    {
        $this->actingAs($this->admin())->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($this->trainer())->get('/dashboard')->assertRedirect(route('manage.dashboard'));
        $this->actingAs($this->learner())->get('/dashboard')->assertRedirect(route('learn.dashboard'));
    }

    public function test_learners_cannot_open_manage_or_admin_pages(): void
    {
        $learner = $this->learner();
        foreach (['/manage', '/manage/lessons', '/manage/monitoring', '/admin', '/admin/users', '/admin/reports', '/admin/reports/csv'] as $url) {
            $this->actingAs($learner)->get($url)->assertForbidden();
        }
    }

    public function test_trainers_can_manage_content_but_not_admin_pages(): void
    {
        $trainer = $this->trainer();
        $this->actingAs($trainer)->get('/manage/lessons')->assertOk();
        $this->actingAs($trainer)->get('/admin/users')->assertForbidden();
        $this->actingAs($trainer)->get('/learn')->assertForbidden();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/learn')->assertRedirect('/login');
        $this->get('/admin/reports')->assertRedirect('/login');
    }

    public function test_deactivated_users_cannot_log_in(): void
    {
        $learner = $this->learner();
        $learner->update(['is_active' => false]);

        $this->post('/login', ['email' => $learner->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    // ------------------------------------------------------------------ learner

    public function test_completing_a_lesson_moves_the_progress_bar(): void
    {
        $learner = $this->learner();
        $topic = Topic::where('slug', 'phishing')->first();
        $this->assertSame(0, $learner->topicProgress($topic));

        $lesson = $topic->regularLessons()->first();
        $this->actingAs($learner)->post(route('learn.lessons.complete', $lesson))->assertSessionHas('success');

        $this->assertSame(25, $learner->topicProgress($topic)); // 1 of 4 lessons
    }

    public function test_quiz_is_scored_and_can_be_retaken(): void
    {
        $learner = $this->learner();
        $quiz = Topic::where('slug', 'phishing')->first()->quiz;

        $this->actingAs($learner)->post(route('learn.quizzes.submit', $quiz), ['answers' => $this->answers($quiz, wrong: 4)]); // 6 of 10 correct
        $first = QuizAttempt::where('user_id', $learner->id)->latest('id')->first();
        $this->assertSame(60, $first->score);
        $this->assertFalse($first->passed);

        $this->actingAs($learner)->get(route('learn.quizzes.result', $first))->assertOk()->assertSee('60%')->assertSee($quiz->questions->first()->explanation);

        $this->actingAs($learner)->post(route('learn.quizzes.submit', $quiz), ['answers' => $this->answers($quiz)]);
        $this->assertSame(2, QuizAttempt::where('user_id', $learner->id)->count());
        $this->assertSame(100, QuizAttempt::where('user_id', $learner->id)->latest('id')->first()->score);
    }

    public function test_quiz_requires_every_question_to_be_answered(): void
    {
        $quiz = Topic::where('slug', 'phishing')->first()->quiz;

        $this->actingAs($this->learner())
            ->post(route('learn.quizzes.submit', $quiz), ['answers' => []])
            ->assertSessionHasErrors();
    }

    public function test_learners_cannot_see_other_learners_attempts(): void
    {
        $other = QuizAttempt::where('user_id', '!=', $this->learner()->id)->first();

        $this->actingAs($this->learner())->get(route('learn.quizzes.result', $other))->assertForbidden();
    }

    public function test_scenario_gives_safe_and_unsafe_feedback(): void
    {
        $learner = $this->learner();
        $scenario = Scenario::where('title', 'Account Lock Warning')->first();
        $this->actingAs($learner)->get(route('learn.scenarios.show', $scenario))->assertOk()->assertSee('TRAINING SIMULATION');

        $safe = $scenario->options()->where('is_safe', true)->first();
        $this->actingAs($learner)->post(route('learn.scenarios.answer', $scenario), ['option_id' => $safe->id])->assertRedirect();
        $this->actingAs($learner)->get(route('learn.scenarios.result', $learner->scenarioAttempts()->latest('id')->first()))->assertSee('Safe choice!');
        $this->assertSame(0, $learner->recommendations()->count());
    }

    // ------------------------------------------------------------------ recommendations

    public function test_failing_a_quiz_creates_a_recommendation_that_follow_up_clears(): void
    {
        $learner = $this->learner();
        $topic = Topic::where('slug', 'phishing')->first();

        // 1. Score 60% -> recommendation created (only once).
        $this->actingAs($learner)->post(route('learn.quizzes.submit', $topic->quiz), ['answers' => $this->answers($topic->quiz, wrong: 4)]);
        $this->actingAs($learner)->post(route('learn.quizzes.submit', $topic->quiz), ['answers' => $this->answers($topic->quiz, wrong: 5)]);
        $this->assertSame(1, $learner->recommendations()->pending()->count());
        $this->assertStringContainsString('Scored 60%', $learner->recommendations()->first()->reason);

        // 2. Passing the retake alone is not enough...
        $this->travel(5)->minutes();
        $this->actingAs($learner)->post(route('learn.quizzes.submit', $topic->quiz), ['answers' => $this->answers($topic->quiz)]);
        $this->assertSame(1, $learner->recommendations()->pending()->count());

        // 3. ...the follow-up review lesson must also be completed.
        $this->actingAs($learner)->post(route('learn.lessons.complete', $topic->followupLessons()->first()));
        $this->assertSame(0, $learner->recommendations()->pending()->count());
        $this->assertSame('completed', $learner->recommendations()->first()->status);
    }

    public function test_choosing_an_unsafe_option_creates_a_recommendation(): void
    {
        $learner = $this->learner();
        $scenario = Scenario::where('title', 'Urgent Payroll Email')->first();
        $unsafe = $scenario->options()->where('is_safe', false)->first();

        $this->actingAs($learner)->post(route('learn.scenarios.answer', $scenario), ['option_id' => $unsafe->id]);

        $recommendation = $learner->recommendations()->pending()->first();
        $this->assertNotNull($recommendation);
        $this->assertStringContainsString('Urgent Payroll Email', $recommendation->reason);
        $this->actingAs($learner)->get(route('learn.recommendations'))->assertOk()->assertSee('Phishing Review: The SLAM Method');
    }

    public function test_scenario_answer_must_belong_to_the_scenario(): void
    {
        $scenario = Scenario::where('title', 'Urgent Payroll Email')->first();
        $otherOption = Scenario::where('id', '!=', $scenario->id)->first()->options()->first();

        $this->actingAs($this->learner())
            ->post(route('learn.scenarios.answer', $scenario), ['option_id' => $otherOption->id])
            ->assertSessionHasErrors('option_id');
    }

    // ------------------------------------------------------------------ certificate

    public function test_certificate_unlocks_after_all_lessons_and_a_passed_quiz(): void
    {
        $learner = $this->learner();
        $topic = Topic::where('slug', 'unsafe-downloads')->first();

        $this->actingAs($learner)->get(route('learn.certificates.show', $topic))->assertRedirect(route('learn.topics.show', $topic));

        foreach ($topic->regularLessons as $lesson) {
            $this->actingAs($learner)->post(route('learn.lessons.complete', $lesson));
        }
        $this->actingAs($learner)->post(route('learn.quizzes.submit', $topic->quiz), ['answers' => $this->answers($topic->quiz)]);

        $this->actingAs($learner)->get(route('learn.certificates.show', $topic))
            ->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    // ------------------------------------------------------------------ trainer

    public function test_trainer_can_create_lesson_quiz_question_scenario_and_assignment(): void
    {
        $trainer = $this->trainer();
        $topic = Topic::where('slug', 'phishing')->first();

        $this->actingAs($trainer)->post(route('manage.lessons.store'), [
            'topic_id' => $topic->id, 'title' => 'QR Code Phishing', 'content' => '<p>Quishing</p>', 'order' => 4,
        ])->assertRedirect();
        $this->assertDatabaseHas('lessons', ['title' => 'QR Code Phishing', 'is_followup' => false]);

        // A topic can only have one quiz.
        $this->actingAs($trainer)->post(route('manage.quizzes.store'), ['topic_id' => $topic->id, 'title' => 'Second', 'passing_score' => 70])
            ->assertSessionHasErrors('topic_id');

        $this->actingAs($trainer)->post(route('manage.questions.store'), [
            'quiz_id' => $topic->quiz->id,
            'question_text' => 'What does a padlock icon prove?',
            'explanation' => 'Only that the connection is encrypted.',
            'choices' => [['text' => 'The site is safe'], ['text' => 'Only encryption'], ['text' => 'Nothing'], ['text' => 'It is a bank']],
            'correct' => 1,
        ])->assertRedirect(route('manage.quizzes.show', $topic->quiz));
        $this->assertSame(11, $topic->quiz->questions()->count());

        $this->actingAs($trainer)->post(route('manage.scenarios.store'), [
            'topic_id' => $topic->id, 'title' => 'Fake Scholarship', 'scenario_type' => 'email', 'setup_content' => '<p>You won!</p>',
            'options' => [
                ['option_text' => 'Claim it', 'feedback' => 'Unsafe'],
                ['option_text' => 'Verify with the Scholarship Office', 'is_safe' => '1', 'feedback' => 'Safe'],
                ['option_text' => '', 'feedback' => ''],
                ['option_text' => '', 'feedback' => ''],
            ],
        ])->assertRedirect();
        $this->assertSame(2, Scenario::where('title', 'Fake Scholarship')->first()->options()->count());

        $department = Department::first();
        $this->actingAs($trainer)->post(route('manage.assignments.store'), [
            'topic_id' => $topic->id, 'target' => 'department', 'department_id' => $department->id, 'due_date' => now()->addWeek()->toDateString(),
        ])->assertRedirect(route('manage.assignments.index'));
        $this->assertDatabaseHas('assignments', ['department_id' => $department->id, 'assigned_by' => $trainer->id]);
    }

    public function test_trainer_can_edit_a_question_and_change_the_correct_answer(): void
    {
        $question = Topic::where('slug', 'phishing')->first()->quiz->questions()->first();
        $choiceIds = $question->choices()->orderBy('id')->pluck('id')->all();

        $this->actingAs($this->trainer())->put(route('manage.questions.update', $question), [
            'quiz_id' => $question->quiz_id,
            'question_text' => 'Updated question?',
            'explanation' => 'Updated explanation.',
            'choices' => [['text' => 'A'], ['text' => 'B'], ['text' => 'C'], ['text' => 'D']],
            'correct' => 3,
        ])->assertRedirect();

        $this->assertSame('Updated question?', $question->fresh()->question_text);
        $this->assertSame($choiceIds, $question->choices()->orderBy('id')->pluck('id')->all()); // same rows, updated in place
        $this->assertSame('D', $question->choices()->where('is_correct', true)->value('choice_text'));
    }

    public function test_scenario_needs_at_least_one_safe_option(): void
    {
        $this->actingAs($this->trainer())->post(route('manage.scenarios.store'), [
            'topic_id' => Topic::first()->id, 'title' => 'Bad', 'scenario_type' => 'situation', 'setup_content' => '<p>x</p>',
            'options' => [['option_text' => 'A', 'feedback' => 'x'], ['option_text' => 'B', 'feedback' => 'y']],
        ])->assertSessionHasErrors('options');
    }

    // ------------------------------------------------------------------ admin

    public function test_reports_filter_and_export(): void
    {
        $admin = $this->admin();
        $filters = ['department_id' => Department::first()->id, 'topic_id' => Topic::first()->id, 'from' => now()->subMonths(3)->toDateString(), 'to' => now()->toDateString()];

        $this->actingAs($admin)->get(route('admin.reports.index', $filters))->assertOk()->assertSee('Most-missed questions');

        $this->actingAs($admin)->get(route('admin.reports.pdf', $filters))->assertOk()->assertHeader('content-type', 'application/pdf');

        $csv = $this->actingAs($admin)->get(route('admin.reports.csv', $filters));
        $csv->assertOk();
        $this->assertStringContainsString('MOST-MISSED QUESTIONS', $csv->streamedContent());
        $this->assertStringContainsString(Department::first()->name, $csv->streamedContent());
    }

    public function test_admin_can_manage_users_and_departments(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.departments.store'), ['name' => 'College of Engineering'])->assertRedirect();
        $department = Department::where('name', 'College of Engineering')->first();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'New Trainer', 'email' => 'new.trainer@securemind.test', 'role' => 'trainer',
            'department_id' => $department->id, 'password' => 'Secure2026pass', 'password_confirmation' => 'Secure2026pass', 'is_active' => '1',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'new.trainer@securemind.test', 'role' => 'trainer']);

        // Admin cannot delete or demote themselves.
        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertSessionHas('error');
        $this->actingAs($admin)->put(route('admin.users.update', $admin), ['name' => 'Admin', 'email' => $admin->email, 'role' => 'learner']);
        $this->assertSame('admin', $admin->fresh()->role);
    }

    // ------------------------------------------------------------------ smoke test

    public function test_every_page_renders_for_its_role(): void
    {
        $learner = User::where('email', 'maria.santos@securemind.test')->first(); // has activity
        $topic = Topic::first();
        $scenario = Scenario::first();
        $attempt = $learner->quizAttempts()->first();

        $pages = [
            [$learner, ['/learn', route('learn.topics.show', 'weak-authentication'), route('learn.lessons.show', Lesson::first()), route('learn.quizzes.show', $topic->quiz),
                route('learn.quizzes.result', $attempt), route('learn.scenarios.show', $scenario), route('learn.progress'), route('learn.recommendations'), route('profile.edit')]],
            [$this->trainer(), ['/manage', '/manage/lessons', '/manage/lessons/create', route('manage.lessons.show', Lesson::first()), route('manage.lessons.edit', Lesson::first()),
                '/manage/quizzes', route('manage.quizzes.show', $topic->quiz), route('manage.quizzes.edit', $topic->quiz),
                route('manage.questions.create', ['quiz_id' => $topic->quiz->id]), route('manage.questions.edit', $topic->quiz->questions->first()),
                '/manage/scenarios', '/manage/scenarios/create', route('manage.scenarios.show', $scenario), route('manage.scenarios.edit', $scenario),
                '/manage/assignments', '/manage/assignments/create', '/manage/monitoring', '/manage/monitoring?topic_id=1&department_id=1']],
            [$this->admin(), ['/admin', '/admin/users', '/admin/users/create', route('admin.users.edit', $learner), '/admin/departments',
                '/admin/departments/create', '/admin/reports', '/manage/quizzes/create']],
        ];

        foreach ($pages as [$user, $urls]) {
            foreach ($urls as $url) {
                $this->actingAs($user)->get($url)->assertOk();
            }
        }
    }

    public function test_public_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Unsafe Downloads');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk()->assertSee("Registrar's Office");
    }
}
