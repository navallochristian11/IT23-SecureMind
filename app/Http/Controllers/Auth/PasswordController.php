<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Support\UserSessions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     * Password protection: the new password must differ from the current one, and every
     * other signed-in device is signed out (in case someone else knew the old password).
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed', 'different:current_password'],
        ], [
            'password.different' => 'Your new password must be different from your current password.',
        ]);

        $user = $request->user();
        $user->update(['password' => Hash::make($validated['password'])]);

        $ended = UserSessions::endOtherSessions($user, $request->session()->getId());
        ActivityLog::record('security', 'password.changed', "Password changed ({$ended} other session(s) signed out)", $user);

        return back()->with('status', 'password-updated')->with('sessions_ended', $ended);
    }
}
