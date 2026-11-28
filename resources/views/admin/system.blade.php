@extends('layouts.app')
@section('title', 'System Configuration')

@section('content')
    <h1 class="h3 page-title mb-1">System Configuration</h1>
    <p class="text-muted mb-4">Read-only overview of how SecureMind is set up. Values come from <code>.env</code>, <code>config/</code> and the database.</p>

    <div class="row g-4">
        @foreach ([
            ['bi-hdd-stack', 'Application', $application],
            ['bi-mortarboard', 'Training', $training],
            ['bi-shield-lock', 'Security functions', $security],
        ] as [$icon, $title, $rows])
            <div class="{{ $title === 'Security functions' ? 'col-12' : 'col-xl-6' }}">
                <div class="card h-100">
                    <div class="card-header"><i class="bi {{ $icon }} me-1"></i> {{ $title }}</div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <tbody>
                                @foreach ($rows as $label => $value)
                                    <tr>
                                        <th class="small text-muted fw-semibold" style="width: 32%;">{{ $label }}</th>
                                        <td class="small {{ str_contains((string) $value, 'turn off') ? 'text-danger fw-semibold' : '' }}">{{ $value }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
