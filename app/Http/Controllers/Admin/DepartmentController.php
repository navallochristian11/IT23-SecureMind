<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        return view('admin.departments.index', [
            'departments' => Department::withCount(['users', 'assignments'])->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.departments.form', ['department' => new Department()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Department::create($request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name'],
        ]));

        return redirect()->route('admin.departments.index')->with('success', 'Department created.');
    }

    public function edit(Department $department): View
    {
        return view('admin.departments.form', ['department' => $department]);
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $department->update($request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('departments', 'name')->ignore($department->id)],
        ]));

        return redirect()->route('admin.departments.index')->with('success', 'Department updated.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        // Users in this department are kept; their department becomes empty.
        $department->delete();

        return back()->with('success', 'Department deleted.');
    }
}
