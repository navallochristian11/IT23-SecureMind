<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\InboxAttempt;
use App\Models\InboxEmail;
use App\Models\Question;
use App\Models\Scenario;
use App\Models\Topic;
use App\Models\User;
use App\Services\TrainingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Image-based questions, new scenario types, the phishing inbox simulation,
 * the final exam and certificate verification.
 */
class TrainingFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function learner(): User
    {
        return User::where('email', 'learner@securemind.test')->firstOrFail();
    }

    /** Finish every topic (all lessons + quiz passed) through the real training service. */
    private function completeAllTopics(User $user): void
    {
        $training = app(TrainingService::class);

        foreach (Topic::with(['regularLessons', 'quiz.questions.choices'])->get() as $topic) {
            foreach ($topic->regularLessons as $lesson) {
                $training->completeLesson($user, $lesson);
            }
            $training->submitQuiz($user, $topic->quiz, $topic->quiz->questions
                ->mapWithKeys(fn ($q) => [$q->id => $q->choices->firstWhere('is_correct', true)->id])->all());
        }
    }

    private function startExam(User $learner): ExamAttempt
    {
        $this->actingAs($learner)->post(route('learn.exam.start'))->assertRedirect();

        return $learner->examAttempts()->latest('id')->firstOrFail()->load('answers.question.quiz', 'answers.question.choices');
    }

    // ------------------------------------------------------------------ content

    public function test_each_topic_has_ten_questions_and_half_of_them_use_images(): void
    {
        foreach (Topic::with('quiz.questions', 'regularLessons', 'scenarios')->get() as $topic) {
            $this->assertCount(10, $topic->quiz->questions, $topic->name);
            $this->assertSame(5, $topic->quiz->questions->whereNotNull('image_path')->count(), $topic->name);
            $this->assertCount(4, $topic->regularLessons, $topic->name);
            $this->assertCount(4, $topic->scenarios, $topic->name);
        }

        $paths = Question::whereNotNull('image_path')->pluck('image_path')
            ->merge(Scenario::whereNotNull('image_path')->pluck('image_path'));
        foreach ($paths as $path) {
            $this->assertFileExists(public_path($path));
        }
    }

    public function test_quiz_page_shows_image_questions(): void
    {
        $quiz = Topic::where('slug', 'phishing')->first()->quiz;

        $this->actingAs($this->learner())->get(route('learn.quizzes.show', $quiz))
            ->assertOk()
            ->assertSee('10 questions')
            ->assertSee('images/training/phishing/mailbox-full.svg');
    }

    public function test_phone_call_and_web_page_scenarios_render(): void
    {
        foreach (['The VPN Helpdesk Call' => 'University IT Helpdesk', '"Grades Are Out!" Login Page' => 'grades-portal.info', 'Parking Fine QR Code' => 'qr-parking-ticket.svg'] as $title => $text) {
            $scenario = Scenario::where('title', $title)->firstOrFail();
            $this->actingAs($this->learner())->get(route('learn.scenarios.show', $scenario))
                ->assertOk()->assertSee($text, false)->assertSee('TRAINING SIMULATION');
        }
    }

    public function test_twitter_case_study_lesson_is_available(): void
    {
        $topic = Topic::where('slug', 'social-engineering')->first();
        $lesson = $topic->regularLessons->firstWhere('title', 'Case Study: The 2020 Twitter Phone-Phishing Attack');

        $this->assertNotNull($lesson);
        $this->actingAs($this->learner())->get(route('learn.lessons.show', $lesson))->assertOk()->assertSee('July 15, 2020');
    }

    // ------------------------------------------------------------------ phishing inbox simulation

    public function test_inbox_requires_every_email_to_be_flagged(): void
    {
        $learner = $this->learner();

        $this->actingAs($learner)->get(route('learn.inbox.show'))->assertOk()->assertSee('Report as phishing');
        $this->actingAs($learner)->post(route('learn.inbox.submit'), ['verdicts' => [InboxEmail::first()->id => 'phishing']])
            ->assertSessionHasErrors();

        $this->assertSame(0, $learner->inboxAttempts()->count());
    }

    public function test_inbox_is_scored_and_missed_phishing_creates_follow_up_training(): void
    {
        $learner = $this->learner();
        $emails = InboxEmail::all();
        $phishing = $emails->where('is_phishing', true);

        // Trust everything: every phishing email is missed.
        $this->actingAs($learner)->post(route('learn.inbox.submit'), [
            'verdicts' => $emails->mapWithKeys(fn ($e) => [$e->id => 'legitimate'])->all(),
        ])->assertRedirect();

        $attempt = $learner->inboxAttempts()->firstOrFail();
        $this->assertSame($phishing->count(), $attempt->missed_phishing);
        $this->assertSame((int) round(($emails->count() - $phishing->count()) / $emails->count() * 100), $attempt->score);
        $this->assertFalse($attempt->passed);

        // One pending recommendation for each topic of the missed emails.
        $this->assertEqualsCanonicalizing(
            $phishing->pluck('topic_id')->unique()->values()->all(),
            $learner->recommendations()->pending()->pluck('topic_id')->all(),
        );

        $this->actingAs($learner)->get(route('learn.inbox.result', $attempt))
            ->assertOk()->assertSee('Missed phishing')->assertSee('Red flags:');

        // A perfect attempt passes.
        $this->actingAs($learner)->post(route('learn.inbox.submit'), [
            'verdicts' => $emails->mapWithKeys(fn ($e) => [$e->id => $e->is_phishing ? 'phishing' : 'legitimate'])->all(),
        ]);
        $this->assertSame(100, $learner->inboxAttempts()->latest('id')->first()->score);

        // Nobody else can open the result.
        $maria = User::where('email', 'maria.santos@securemind.test')->first();
        $this->actingAs($maria)->get(route('learn.inbox.result', $attempt))->assertForbidden();
    }

    // ------------------------------------------------------------------ final exam

    public function test_final_exam_is_locked_until_every_topic_is_completed(): void
    {
        $learner = $this->learner();

        $this->actingAs($learner)->get(route('learn.exam.index'))->assertOk()->assertSee('Locked');
        $this->actingAs($learner)->post(route('learn.exam.start'))
            ->assertRedirect(route('learn.exam.index'))->assertSessionHas('error');

        $this->assertSame(0, $learner->examAttempts()->count());
    }

    public function test_final_exam_draws_from_every_topic_and_passing_issues_the_program_certificate(): void
    {
        $learner = $this->learner();
        $this->completeAllTopics($learner);
        $this->assertSame(4, $learner->certificates()->where('type', 'topic')->count()); // issued automatically

        $attempt = $this->startExam($learner);
        $exam = Exam::current();
        $this->assertCount($exam->questions_per_topic * 4, $attempt->answers);
        $this->assertSame(4, $attempt->answers->pluck('question.quiz.topic_id')->unique()->count());

        // Starting again resumes the same attempt instead of drawing new questions.
        $this->actingAs($learner)->post(route('learn.exam.start'));
        $this->assertSame(1, $learner->examAttempts()->count());

        $this->actingAs($learner)->get(route('learn.exam.take', $attempt))->assertOk()->assertSee('Time left');

        $answers = $attempt->answers->mapWithKeys(fn ($a) => [$a->question_id => $a->question->choices->firstWhere('is_correct', true)->id])->all();
        $this->actingAs($learner)->post(route('learn.exam.submit', $attempt), ['answers' => $answers])
            ->assertRedirect(route('learn.exam.result', $attempt));

        $attempt->refresh();
        $this->assertSame(100, $attempt->score);
        $this->assertTrue($attempt->passed);
        $this->assertCount(4, $attempt->topic_scores);
        $this->assertNotNull($learner->certificates()->where('type', 'program')->first());

        $this->actingAs($learner)->get(route('learn.exam.result', $attempt))->assertOk()->assertSee('PASSED');
        $this->actingAs($learner)->get(route('learn.exam.certificate'))->assertOk()->assertHeader('content-type', 'application/pdf');

        // A second submission cannot change a graded attempt.
        $this->actingAs($learner)->post(route('learn.exam.submit', $attempt), ['answers' => []]);
        $this->assertSame(100, $attempt->fresh()->score);
    }

    public function test_exam_answers_sent_after_the_time_limit_are_not_accepted(): void
    {
        $learner = $this->learner();
        $this->completeAllTopics($learner);
        $attempt = $this->startExam($learner);
        $answers = $attempt->answers->mapWithKeys(fn ($a) => [$a->question_id => $a->question->choices->firstWhere('is_correct', true)->id])->all();

        $this->travel(Exam::current()->time_limit_minutes + 5)->minutes();
        $this->actingAs($learner)->post(route('learn.exam.submit', $attempt), ['answers' => $answers]);

        $attempt->refresh();
        $this->assertTrue($attempt->timed_out);
        $this->assertSame(0, $attempt->score);
        $this->assertFalse($attempt->passed);
        $this->assertSame(4, $learner->recommendations()->pending()->count()); // every topic below the passing mark
    }

    public function test_weak_exam_topics_get_follow_up_training(): void
    {
        $learner = $this->learner();
        $this->completeAllTopics($learner);
        $attempt = $this->startExam($learner);
        $phishingId = Topic::where('slug', 'phishing')->value('id');

        // Every phishing question wrong, everything else right: 15/20 = 75% (passes overall).
        $answers = $attempt->answers->mapWithKeys(fn ($a) => [
            $a->question_id => $a->question->choices->firstWhere('is_correct', $a->question->quiz->topic_id !== $phishingId)->id,
        ])->all();
        $this->actingAs($learner)->post(route('learn.exam.submit', $attempt), ['answers' => $answers]);

        $attempt->refresh();
        $this->assertSame(75, $attempt->score);
        $this->assertTrue($attempt->passed);
        $this->assertSame([$phishingId], $learner->recommendations()->pending()->pluck('topic_id')->all());
        $this->actingAs($learner)->get(route('learn.exam.result', $attempt))->assertOk()->assertSee('follow-up assigned');
    }

    public function test_learners_cannot_open_another_learners_exam(): void
    {
        $attempt = ExamAttempt::firstOrFail(); // seeded attempt of another learner

        $this->actingAs($this->learner())->get(route('learn.exam.result', $attempt))->assertForbidden();
        $this->actingAs($this->learner())->post(route('learn.exam.submit', $attempt), ['answers' => []])->assertForbidden();
    }

    // ------------------------------------------------------------------ certificates

    public function test_certificates_can_be_verified_publicly(): void
    {
        $maria = User::where('email', 'maria.santos@securemind.test')->first();
        $certificate = $maria->certificates()->firstOrFail();

        $page = $this->get(route('certificates.verify', $certificate->code));
        $page->assertOk()->assertSee('Valid certificate')->assertSee('Maria Santos');
        $this->assertStringNotContainsString($maria->email, $page->getContent()); // no personal contact data

        // Codes typed in lower case or with spaces still work.
        $typed = strtolower(str_replace('-', ' ', $certificate->code));
        $this->get(route('certificates.verify.form', ['code' => $typed]))->assertRedirect(route('certificates.verify', $certificate->code));

        $this->get(route('certificates.verify', 'SM-AAAA-BBBB-CCCC'))->assertOk()->assertSee('No certificate found');
        $this->get('/verify/garbage')->assertOk()->assertSee('No certificate found');
    }

    public function test_certificate_codes_are_random_and_unique(): void
    {
        $codes = Certificate::pluck('code');

        $this->assertSame($codes->count(), $codes->unique()->count());
        foreach ($codes as $code) {
            $this->assertMatchesRegularExpression('/^SM-[A-Z2-9]{4}-[A-Z2-9]{4}-[A-Z2-9]{4}$/', $code);
        }
    }

    public function test_my_certificates_page_and_topic_pdf(): void
    {
        $maria = User::where('email', 'maria.santos@securemind.test')->first();
        $certificate = $maria->certificates()->where('type', 'topic')->with('topic')->firstOrFail();

        $this->actingAs($maria)->get(route('learn.certificates.index'))->assertOk()->assertSee($certificate->code);
        $this->actingAs($maria)->get(route('learn.certificates.show', $certificate->topic))
            ->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    // ------------------------------------------------------------------ trainer tools

    public function test_trainer_can_manage_inbox_emails_and_exam_settings(): void
    {
        $trainer = User::where('email', 'trainer@securemind.test')->first();

        $this->actingAs($trainer)->post(route('manage.inbox.store'), [
            'topic_id' => Topic::first()->id,
            'sender_name' => 'Fake Bank',
            'sender_email' => 'alerts@fake-bank.test',
            'subject' => 'Verify your card',
            'received_label' => '9:00 AM',
            'body' => '<p>Click <span class="sim-link" data-href="http://evil.test">here</span></p><script>alert(1)</script>',
            'is_phishing' => '1',
            'explanation' => 'Fake bank domain.',
            'order' => 20,
        ])->assertRedirect();

        $email = InboxEmail::where('subject', 'Verify your card')->firstOrFail();
        $this->assertTrue($email->is_phishing);
        $this->assertStringNotContainsString('<script', $email->body);
        $this->assertStringContainsString('data-href="http://evil.test"', $email->body);
        $this->actingAs($trainer)->get(route('manage.inbox.show', $email))->assertOk()->assertSee('PHISHING');

        $this->actingAs($trainer)->put(route('manage.exam.update'), [
            'title' => 'Final Exam 2026', 'questions_per_topic' => 3, 'passing_score' => 80, 'time_limit_minutes' => 20, 'is_active' => '1',
        ])->assertRedirect(route('manage.exam.index'));
        $this->assertSame(3, Exam::current()->questions_per_topic);
    }

    public function test_new_pages_render_for_each_role(): void
    {
        $maria = User::where('email', 'maria.santos@securemind.test')->first();
        $inboxAttempt = InboxAttempt::firstOrFail();
        $examAttempt = $maria->examAttempts()->firstOrFail();
        $email = InboxEmail::first();

        $pages = [
            [$maria, [route('learn.dashboard'), route('learn.inbox.show'), route('learn.exam.index'), route('learn.exam.result', $examAttempt),
                route('learn.certificates.index'), route('learn.topics.show', 'phishing'), route('learn.topics.show', 'social-engineering'), route('profile.edit')]],
            [$inboxAttempt->user, [route('learn.inbox.result', $inboxAttempt)]],
            [User::where('role', 'trainer')->first(), [route('manage.inbox.index'), route('manage.inbox.create'), route('manage.inbox.show', $email),
                route('manage.inbox.edit', $email), route('manage.exam.index'), route('manage.monitoring'), route('manage.scenarios.index'),
                route('manage.scenarios.edit', Scenario::where('scenario_type', 'call')->first())]],
            [User::where('role', 'admin')->first(), [route('admin.dashboard'), route('admin.logs.index'), route('admin.system'),
                route('admin.reports.index'), route('admin.users.index')]],
        ];

        foreach ($pages as [$user, $urls]) {
            foreach ($urls as $url) {
                $this->actingAs($user)->get($url)->assertOk();
            }
        }

        $this->get(route('certificates.verify.form'))->assertOk();
    }
}
