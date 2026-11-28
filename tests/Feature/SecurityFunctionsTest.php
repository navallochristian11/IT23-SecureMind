<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Topic;
use App\Models\User;
use App\Services\RecommendationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Security functions from the 2nd deliverable:
 * User Authentication and Login Protection, Password Protection, Role-Based Access Control,
 * plus the security/alert logs and the hardening found during the audit.
 */
class SecurityFunctionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    // ------------------------------------------------------------------ login protection

    public function test_successful_login_is_logged_and_tracks_the_last_sign_in(): void
    {
        $this->post('/login', ['email' => 'learner@securemind.test', 'password' => 'password'])->assertRedirect();

        $learner = $this->user('learner@securemind.test');
        $this->assertNotNull($learner->last_login_at);
        $this->assertSame('127.0.0.1', $learner->last_login_ip);
        $this->assertDatabaseHas('activity_logs', ['user_id' => $learner->id, 'event' => 'login.success', 'ip_address' => '127.0.0.1']);
    }

    public function test_failed_logins_are_logged_without_the_password_and_lock_the_account(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->post('/login', ['email' => 'learner@securemind.test', 'password' => 'Wrong-Guess-'.$i]);
        }

        $this->assertGuest();
        $this->assertSame(5, ActivityLog::where('event', 'login.failed')->where('description', 'like', '%learner@securemind.test%')->count());
        $this->assertDatabaseHas('activity_logs', ['event' => 'login.lockout', 'severity' => 'danger']);

        // Even the right password is refused while the account is locked.
        $this->post('/login', ['email' => 'learner@securemind.test', 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();

        // The guessed passwords are never written to the log.
        $this->assertFalse(ActivityLog::where('description', 'like', '%Wrong-Guess%')->exists());
        $this->assertFalse(ActivityLog::whereNotNull('properties')->get()->contains(fn ($log) => str_contains(json_encode($log->properties), 'Wrong-Guess')));
    }

    public function test_deactivated_users_are_signed_out_on_their_next_request(): void
    {
        $learner = $this->user('learner@securemind.test');
        $this->actingAs($learner)->get('/learn')->assertOk();

        $learner->update(['is_active' => false]);

        $this->get('/learn')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertDatabaseHas('activity_logs', ['user_id' => $learner->id, 'event' => 'session.terminated']);
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    // ------------------------------------------------------------------ role-based access control

    public function test_blocked_page_access_is_logged(): void
    {
        $learner = $this->user('learner@securemind.test');

        $this->actingAs($learner)->get('/admin/users')->assertForbidden();

        $this->assertDatabaseHas('activity_logs', ['user_id' => $learner->id, 'event' => 'access.denied', 'category' => 'security']);
    }

    public function test_trainers_cannot_open_admin_logs_or_system_pages(): void
    {
        $trainer = $this->user('trainer@securemind.test');

        $this->actingAs($trainer)->get(route('admin.logs.index'))->assertForbidden();
        $this->actingAs($trainer)->get(route('admin.system'))->assertForbidden();
    }

    // ------------------------------------------------------------------ password protection

    public function test_common_and_personal_passwords_are_refused(): void
    {
        $department = Department::first();
        $form = ['name' => 'Pedro Penduko', 'email' => 'pedro@securemind.test', 'department_id' => $department->id];

        foreach (['Password123', 'Qwerty2026', '12345678a', 'Welcome2026!', 'Pedro2004xyz', 'aaaa1111'] as $weak) {
            $this->post('/register', $form + ['password' => $weak, 'password_confirmation' => $weak])
                ->assertSessionHasErrors('password');
        }
        $this->assertGuest();

        $this->post('/register', $form + ['password' => 'Blue-Mango-Rides-7-Jeepneys!', 'password_confirmation' => 'Blue-Mango-Rides-7-Jeepneys!'])
            ->assertRedirect();
        $this->assertAuthenticated();
        $this->assertSame('learner', $this->user('pedro@securemind.test')->role); // registration can never pick a role
        $this->assertDatabaseHas('activity_logs', ['event' => 'account.registered']);
    }

    public function test_registration_ignores_a_submitted_role(): void
    {
        $this->post('/register', [
            'name' => 'Sneaky User', 'email' => 'sneaky@securemind.test', 'department_id' => Department::first()->id,
            'password' => 'Quiet-Harbor-93-Lamps', 'password_confirmation' => 'Quiet-Harbor-93-Lamps', 'role' => 'admin', 'is_active' => '1',
        ]);

        $this->assertSame('learner', $this->user('sneaky@securemind.test')->role);
    }

    public function test_password_change_requires_a_different_strong_password_and_is_logged(): void
    {
        $learner = $this->user('learner@securemind.test');
        $oldToken = $learner->remember_token;

        $this->actingAs($learner)->from('/profile')->put('/password', [
            'current_password' => 'password', 'password' => 'Password123', 'password_confirmation' => 'Password123',
        ])->assertSessionHasErrorsIn('updatePassword', 'password');

        $this->actingAs($learner)->from('/profile')->put('/password', [
            'current_password' => 'password', 'password' => 'Sturdy-Lantern-48-Rivers', 'password_confirmation' => 'Sturdy-Lantern-48-Rivers',
        ])->assertSessionHasNoErrors();

        $learner->refresh();
        $this->assertTrue(Hash::check('Sturdy-Lantern-48-Rivers', $learner->password));
        $this->assertNotSame($oldToken, $learner->remember_token); // "remember me" on other devices stops working
        $this->assertDatabaseHas('activity_logs', ['user_id' => $learner->id, 'event' => 'password.changed']);
    }

    public function test_forgot_password_does_not_reveal_which_emails_have_accounts(): void
    {
        Notification::fake();
        $message = 'If an account exists for that email, a password reset link has been sent. Check your inbox (and the spam folder).';

        $this->from('/forgot-password')->post('/forgot-password', ['email' => 'learner@securemind.test'])
            ->assertSessionHasNoErrors()->assertSessionHas('status', $message);
        $this->from('/forgot-password')->post('/forgot-password', ['email' => 'nobody@securemind.test'])
            ->assertSessionHasNoErrors()->assertSessionHas('status', $message);

        $this->assertSame(2, ActivityLog::where('event', 'password.reset_requested')->count());
    }

    public function test_admins_cannot_delete_their_own_account_from_the_profile_page(): void
    {
        $admin = $this->user('admin@securemind.test');

        $this->actingAs($admin)->delete('/profile', ['password' => 'password'])->assertSessionHas('error');

        $this->assertNotNull($admin->fresh());
    }

    // ------------------------------------------------------------------ admin changes are logged

    public function test_admin_user_changes_are_logged(): void
    {
        $admin = $this->user('admin@securemind.test');
        $learner = $this->user('liza.fernandez@securemind.test');

        $this->actingAs($admin)->put(route('admin.users.update', $learner), [
            'name' => $learner->name, 'email' => $learner->email, 'role' => 'trainer', 'department_id' => $learner->department_id,
        ])->assertRedirect(route('admin.users.index'));

        $learner->refresh();
        $this->assertFalse($learner->is_active);
        $log = ActivityLog::where('event', 'user.deactivated')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertStringContainsString('role Learner → Trainer', $log->description);
        $this->assertSame($admin->id, $log->user_id);
    }

    // ------------------------------------------------------------------ safe content

    public function test_trainer_html_is_sanitized_before_it_is_saved(): void
    {
        $trainer = $this->user('trainer@securemind.test');

        $this->actingAs($trainer)->post(route('manage.lessons.store'), [
            'topic_id' => Topic::first()->id,
            'title' => 'XSS test',
            'content' => '<p onclick="steal()">Hello</p><script>alert(1)</script><a href="javascript:alert(1)">x</a><img src=x onerror=alert(1)><iframe src="https://evil.test"></iframe>',
            'order' => 9,
        ])->assertRedirect();

        $content = Lesson::where('title', 'XSS test')->value('content');
        $this->assertStringContainsString('<p>Hello</p>', $content);
        foreach (['<script', 'onclick', 'javascript:', 'onerror', '<iframe'] as $bad) {
            $this->assertStringNotContainsString($bad, $content);
        }
        $this->assertDatabaseHas('activity_logs', ['user_id' => $trainer->id, 'event' => 'content.created']);
    }

    public function test_question_images_must_be_real_images_and_are_served_only_to_signed_in_users(): void
    {
        Storage::fake('local');
        $trainer = $this->user('trainer@securemind.test');
        $quiz = Topic::first()->quiz;
        $form = [
            'quiz_id' => $quiz->id, 'question_text' => 'Spot the red flag', 'explanation' => 'Look at the domain.',
            'choices' => [['text' => 'A'], ['text' => 'B'], ['text' => 'C'], ['text' => 'D']], 'correct' => 0,
        ];

        // SVG can contain scripts, so it is refused.
        $svg = UploadedFile::fake()->createWithContent('evil.svg', '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"/>');
        $this->actingAs($trainer)->post(route('manage.questions.store'), $form + ['image' => $svg])->assertSessionHasErrors('image');

        $this->actingAs($trainer)->post(route('manage.questions.store'), $form + [
            'image' => UploadedFile::fake()->image('phish.png', 640, 400), 'image_alt' => 'Fake email',
        ])->assertRedirect();

        $question = Question::where('question_text', 'Spot the red flag')->firstOrFail();
        Storage::disk('local')->assertExists($question->image_path);
        $filename = basename($question->image_path);

        $this->actingAs($trainer)->get(route('media.training', $filename))->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->actingAs($trainer)->get('/media/training/'.rawurlencode('../../.env'))->assertNotFound();

        $this->post('/logout');
        $this->get(route('media.training', $filename))->assertRedirect('/login');
    }

    // ------------------------------------------------------------------ logs and exports

    public function test_admin_can_filter_and_export_the_security_and_activity_logs(): void
    {
        $admin = $this->user('admin@securemind.test');

        $this->actingAs($admin)->get(route('admin.logs.index'))->assertOk()->assertSee('login.lockout');
        $this->actingAs($admin)->get(route('admin.logs.index', ['category' => 'security', 'severity' => 'danger']))
            ->assertOk()->assertSee('Too many failed sign-ins');

        $csv = $this->actingAs($admin)->get(route('admin.logs.csv', ['category' => 'alert']));
        $csv->assertOk();
        $this->assertStringContainsString('follow-up recommended', $csv->streamedContent());
    }

    public function test_report_csv_neutralizes_spreadsheet_formulas(): void
    {
        $learner = $this->user('learner@securemind.test');
        $learner->update(['name' => '=HYPERLINK("http://evil.test","Click")']);

        // Two pending follow-ups put the learner on the at-risk list of the export.
        $recommendations = app(RecommendationService::class);
        $recommendations->recommend($learner, Topic::where('slug', 'phishing')->first(), 'test');
        $recommendations->recommend($learner, Topic::where('slug', 'social-engineering')->first(), 'test');

        $csv = $this->actingAs($this->user('admin@securemind.test'))->get(route('admin.reports.csv'))->streamedContent();

        $this->assertStringContainsString('AT-RISK LEARNERS', $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringNotContainsString('"=HYPERLINK', $csv);
    }

    public function test_system_configuration_page_shows_the_security_settings(): void
    {
        $this->actingAs($this->user('admin@securemind.test'))->get(route('admin.system'))
            ->assertOk()->assertSee('Password policy')->assertSee('Quiz passing score')->assertSee('Laravel');
    }
}
