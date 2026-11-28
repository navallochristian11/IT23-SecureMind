<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\User;
use App\Support\UserSessions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::with('department')
            ->when($request->search, fn ($q, $s) => $q->where(fn ($q) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")))
            ->when($request->role, fn ($q, $r) => $q->where('role', $r))
            ->when($request->department_id, fn ($q, $id) => $q->where('department_id', $id))
            ->orderBy('name')
            ->paginate(15)->withQueryString();

        return view('admin.users.index', ['users' => $users, 'departments' => Department::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(['role' => 'learner', 'is_active' => true]),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['is_active'] = $request->boolean('is_active');

        $user = User::create($data); // password is hashed automatically (see User::casts)

        ActivityLog::record('admin', 'user.created', "Created {$user->roleLabel()} account {$user->email}", properties: ['target_user_id' => $user->id]);

        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user, 'departments' => Department::orderBy('name')->get()]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate($this->rules($user));
        $data['is_active'] = $request->boolean('is_active');

        // Admins cannot lock themselves out.
        if ($user->is($request->user())) {
            $data['role'] = 'admin';
            $data['is_active'] = true;
        }

        if (empty($data['password'])) {
            unset($data['password']); // keep the current password
        }

        $user->fill($data);
        $changes = $this->describeChanges($user);
        $passwordChanged = $user->isDirty('password');
        $deactivated = $user->isDirty('is_active') && ! $user->is_active;
        $user->save();

        // A new password or a deactivation signs the user out everywhere.
        if ($passwordChanged || $deactivated) {
            UserSessions::endOtherSessions($user);
        }

        if ($changes) {
            ActivityLog::record(
                'admin',
                $deactivated ? 'user.deactivated' : 'user.updated',
                "Updated {$user->email}: ".implode('; ', $changes),
                severity: ($deactivated || $user->wasChanged('role')) ? 'warning' : 'info',
                properties: ['target_user_id' => $user->id],
            );
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        ActivityLog::record('admin', 'user.deleted', "Deleted {$user->roleLabel()} account {$user->email}", severity: 'warning', properties: ['target_user_id' => $user->id]);

        $user->delete();

        return back()->with('success', 'User deleted.');
    }

    /** Readable list of what an admin changed (never includes the password itself). */
    private function describeChanges(User $user): array
    {
        $changes = [];
        if ($user->isDirty('role')) {
            $changes[] = 'role '.User::ROLES[$user->getOriginal('role')].' → '.$user->roleLabel();
        }
        if ($user->isDirty('is_active')) {
            $changes[] = $user->is_active ? 'account reactivated' : 'account deactivated';
        }
        if ($user->isDirty('department_id')) {
            $changes[] = 'department changed';
        }
        if ($user->isDirty('email')) {
            $changes[] = 'email '.$user->getOriginal('email').' → '.$user->email;
        }
        if ($user->isDirty('name')) {
            $changes[] = 'name changed';
        }
        if ($user->isDirty('password')) {
            $changes[] = 'password reset by administrator';
        }

        return $changes;
    }

    private function rules(?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'department_id' => ['nullable', 'exists:departments,id'],
            // Required when creating; optional when editing (blank = unchanged).
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::defaults()],
        ];
    }
}
