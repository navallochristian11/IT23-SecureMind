<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form, plus their own recent sign-in activity
     * (so users can spot sign-ins they do not recognize).
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'securityEvents' => $request->user()->activityLogs()
                ->where('category', 'security')
                ->latest('id')->take(10)->get(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            ActivityLog::record('security', 'account.email_changed', "Email changed from {$user->getOriginal('email')} to {$user->email}", $user, 'warning');
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // An administrator deleting their own account could leave the portal with no admin.
        if ($user->isAdmin()) {
            return back()->with('error', 'Administrator accounts cannot be deleted from the profile page. Ask another administrator.');
        }

        ActivityLog::record('security', 'account.deleted', "Account {$user->email} deleted by its owner", $user, 'warning');

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
