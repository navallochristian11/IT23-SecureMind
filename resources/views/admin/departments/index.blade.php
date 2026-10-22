@extends('layouts.app')
@section('title', 'Departments')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title mb-0">Departments</h1>
            <p class="text-muted mb-0">Colleges and offices used to group users in assignments and reports.</p>
        </div>
        <a href="{{ route('admin.departments.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New department</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light"><tr><th>Name</th><th class="text-center">Users</th><th class="text-center">Assignments</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse ($departments as $department)
                        <tr>
                            <td class="fw-semibold"><i class="bi bi-building me-1 text-muted"></i>{{ $department->name }}</td>
                            <td class="text-center"><a href="{{ route('admin.users.index', ['department_id' => $department->id]) }}">{{ $department->users_count }}</a></td>
                            <td class="text-center">{{ $department->assignments_count }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.departments.edit', $department) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.departments.destroy', $department) }}" class="d-inline" onsubmit="return confirm('Delete this department? Its users will be kept without a department.');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty-state"><i class="bi bi-building"></i>No departments yet.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
