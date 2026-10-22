<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Department;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Assign a topic to a whole department or to one learner, with an optional due date. */
class AssignmentController extends Controller
{
    public function index(): View
    {
        $assignments = Assignment::with(['topic', 'department', 'user', 'assigner'])->latest()->paginate(15);

        // How many of the targeted learners already completed the topic.
        $assignments->getCollection()->transform(function (Assignment $assignment) {
            $learners = $assignment->user_id
                ? User::whereKey($assignment->user_id)->get()
                : User::learners()->where('department_id', $assignment->department_id)->get();

            $assignment->learner_count = $learners->count();
            $assignment->completed_count = $learners->filter(fn ($u) => $u->hasCompletedTopic($assignment->topic))->count();

            return $assignment;
        });

        return view('manage.assignments.index', ['assignments' => $assignments]);
    }

    public function create(): View
    {
        return view('manage.assignments.form', [
            'topics' => Topic::orderBy('id')->get(),
            'departments' => Department::orderBy('name')->get(),
            'learners' => User::learners()->with('department')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'topic_id' => ['required', 'exists:topics,id'],
            'target' => ['required', 'in:department,user'],
            'department_id' => ['required_if:target,department', 'nullable', 'exists:departments,id'],
            'user_id' => ['required_if:target,user', 'nullable', Rule::exists('users', 'id')->where('role', 'learner')],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
        ], [
            'department_id.required_if' => 'Choose a department.',
            'user_id.required_if' => 'Choose a learner.',
        ]);

        Assignment::create([
            'topic_id' => $data['topic_id'],
            'assigned_by' => $request->user()->id,
            'department_id' => $data['target'] === 'department' ? $data['department_id'] : null,
            'user_id' => $data['target'] === 'user' ? $data['user_id'] : null,
            'due_date' => $data['due_date'] ?? null,
        ]);

        return redirect()->route('manage.assignments.index')->with('success', 'Training assigned.');
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        $assignment->delete();

        return back()->with('success', 'Assignment removed.');
    }
}
