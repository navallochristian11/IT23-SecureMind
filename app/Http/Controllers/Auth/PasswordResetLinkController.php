<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * Password protection: the answer is ALWAYS the same generic message, so attackers cannot use
     * this form to find out which email addresses have an account (account enumeration).
     * The route is also rate limited (see routes/auth.php) and Laravel throttles repeat links.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink($request->only('email'));

        $user = User::where('email', $request->input('email'))->first();
        ActivityLog::record(
            'security',
            'password.reset_requested',
            'Password reset link requested for '.$request->input('email').($status === Password::RESET_LINK_SENT ? '' : ' (no link sent)'),
            $user,
            $user ? 'info' : 'warning',
        );

        return back()->with('status', 'If an account exists for that email, a password reset link has been sent. Check your inbox (and the spam folder).');
    }
}
