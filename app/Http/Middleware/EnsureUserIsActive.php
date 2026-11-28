<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Login protection: if an administrator deactivates an account while that user is still signed in,
 * the very next request signs them out (deactivation takes effect immediately, not at next login).
 */
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_active) {
            ActivityLog::record('security', 'session.terminated', "Active session ended: account {$user->email} is deactivated", $user, 'warning');

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'This account has been deactivated. Please contact the administrator.']);
        }

        return $next($request);
    }
}
