<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\Exam;
use App\Models\Topic;
use App\Models\User;
use App\Rules\NotCommonPassword;
use App\Support\UserSessions;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination links styled with Bootstrap 5.
        Paginator::useBootstrapFive();

        // Password policy used by registration, password reset, profile and user management:
        // at least 8 characters with letters and numbers, and not a common/personal password.
        Password::defaults(fn () => Password::min(8)->max(128)->letters()->numbers()->rules([new NotCommonPassword]));

        $this->registerSecurityLogging();

        // Data the sidebar needs on every page.
        View::composer('layouts.partials.sidebar', function ($view) {
            $user = auth()->user();
            $view->with('sidebarTopics', Topic::orderBy('id')->get());
            $view->with('pendingCount', $user ? $user->recommendations()->pending()->count() : 0);
            $view->with('examAvailable', Exam::current() !== null);
        });
    }

    /** Authentication events -> security log (passwords are never logged). */
    private function registerSecurityLogging(): void
    {
        Event::listen(function (Login $event) {
            $user = $event->user;
            if (! $user instanceof User || ! $user->is_active) {
                return; // deactivated accounts are logged out and logged by LoginRequest
            }

            // Keep the PREVIOUS sign-in for the "last sign-in" notice, then record this one.
            session()->put('previous_login', [
                'at' => $user->last_login_at?->toIso8601String(),
                'ip' => $user->last_login_ip,
            ]);
            $user->forceFill(['last_login_at' => now(), 'last_login_ip' => request()->ip()])->saveQuietly();

            ActivityLog::record('security', 'login.success', "Signed in ({$user->roleLabel()})", $user);
        });

        Event::listen(function (Failed $event) {
            $email = (string) ($event->credentials['email'] ?? 'unknown');
            ActivityLog::record(
                'security',
                'login.failed',
                $event->user ? "Failed sign-in (wrong password) for {$email}" : "Failed sign-in for unknown account {$email}",
                $event->user instanceof User ? $event->user : null,
                'warning',
                ['email' => $email],
            );
        });

        Event::listen(function (Lockout $event) {
            $email = (string) $event->request->input('email');
            ActivityLog::record(
                'security',
                'login.lockout',
                "Too many failed sign-ins for {$email}: login temporarily locked",
                User::where('email', $email)->first(),
                'danger',
                ['email' => $email],
            );
        });

        Event::listen(function (Logout $event) {
            if ($event->user instanceof User) {
                ActivityLog::record('security', 'logout', 'Signed out', $event->user);
            }
        });

        Event::listen(function (PasswordReset $event) {
            UserSessions::endOtherSessions($event->user);
            ActivityLog::record('security', 'password.reset', 'Password reset with an emailed link (all other sessions signed out)', $event->user, 'warning');
        });

        Event::listen(function (Registered $event) {
            ActivityLog::record('security', 'account.registered', "New learner account registered: {$event->user->email}", $event->user);
        });
    }
}
