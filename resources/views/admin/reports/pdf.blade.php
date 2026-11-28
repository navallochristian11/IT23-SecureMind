<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>SecureMind Report</title>
    {{-- dompdf: simple inline CSS only. Charts are drawn as CSS bars because PDFs cannot run JavaScript. --}}
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        h1 { color: #0b2a6b; font-size: 20px; margin: 0; }
        h2 { color: #0b2a6b; font-size: 14px; margin: 18px 0 6px; border-bottom: 2px solid #1e5bd8; padding-bottom: 3px; }
        .muted { color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0b2a6b; color: #fff; text-align: left; padding: 5px; font-size: 10px; }
        td { padding: 5px; border-bottom: 1px solid #e2e8f0; }
        .stats td { width: 25%; text-align: center; border: 1px solid #cbd5e1; padding: 8px; }
        .stats .value { font-size: 18px; font-weight: bold; color: #0b2a6b; }
        .bar-bg { background: #e2e8f0; height: 10px; width: 100%; }
        .bar { background: #1e5bd8; height: 10px; }
        .center { text-align: center; }
    </style>
</head>
<body>
    <h1>SecureMind: Security Awareness Report</h1>
    <div class="muted">{{ $filterText }}</div>
    <div class="muted">Generated {{ $generatedAt->format('F d, Y g:i A') }}</div>

    @php($s = $report['summary'])
    <h2>Summary</h2>
    <table class="stats">
        <tr>
            <td><div class="value">{{ $s['total_learners'] }}</div>Total learners</td>
            <td><div class="value">{{ $s['completion_rate'] }}%</div>Completion rate</td>
            <td><div class="value">{{ $s['average_score'] }}%</div>Average quiz score</td>
            <td><div class="value">{{ $s['unsafe_rate'] }}%</div>Unsafe scenario choices</td>
        </tr>
    </table>
    <table class="stats" style="margin-top: 6px;">
        <tr>
            <td><div class="value">{{ $s['phishing_detection_rate'] }}%</div>Phishing emails detected ({{ $s['inbox_attempts'] }} inbox attempts)</td>
            <td><div class="value">{{ $s['exam_pass_rate'] }}%</div>Final exam pass rate ({{ $s['exam_attempts'] }} attempts)</td>
            <td><div class="value">{{ $s['pass_rate'] }}%</div>Quiz pass rate ({{ $s['quiz_attempts'] }} attempts)</td>
            <td><div class="value">{{ $s['pending_recommendations'] }}</div>Pending follow-ups ({{ $s['completed_recommendations'] }} completed)</td>
        </tr>
    </table>
    <p class="muted">{{ $s['scenario_attempts'] }} scenario answers. The final exam covers every topic, so the topic filter does not apply to exam numbers.</p>

    <h2>Results by topic</h2>
    <table>
        <tr><th>Topic</th><th>Average score</th><th style="width: 30%;"></th><th class="center">Completion</th><th class="center">Pass rate</th><th class="center">Unsafe</th></tr>
        @foreach ($report['by_topic'] as $row)
            <tr>
                <td>{{ $row['topic'] }}</td>
                <td>{{ $row['average_score'] }}%</td>
                <td><div class="bar-bg"><div class="bar" style="width: {{ $row['average_score'] }}%;"></div></div></td>
                <td class="center">{{ $row['completion_rate'] }}%</td>
                <td class="center">{{ $row['pass_rate'] }}%</td>
                <td class="center">{{ $row['unsafe_rate'] }}%</td>
            </tr>
        @endforeach
    </table>

    <h2>Completion by department</h2>
    <table>
        <tr><th>Department</th><th class="center">Learners</th><th>Completion rate</th><th style="width: 35%;"></th><th class="center">Avg score</th></tr>
        @foreach ($report['by_department'] as $row)
            <tr>
                <td>{{ $row['department'] }}</td>
                <td class="center">{{ $row['learners'] }}</td>
                <td>{{ $row['completion_rate'] }}%</td>
                <td><div class="bar-bg"><div class="bar" style="width: {{ $row['completion_rate'] }}%; background: #0b2a6b;"></div></div></td>
                <td class="center">{{ $row['average_score'] }}%</td>
            </tr>
        @endforeach
    </table>

    <h2>Learners at risk</h2>
    <table>
        <tr><th>Learner</th><th>Department</th><th>Pending follow-ups</th><th class="center">Avg score</th><th>Why</th></tr>
        @forelse ($report['at_risk'] as $row)
            <tr>
                <td>{{ $row['name'] }}</td>
                <td>{{ $row['department'] }}</td>
                <td>{{ $row['pending_topics'] ?: '-' }}</td>
                <td class="center">{{ $row['average_score'] !== null ? $row['average_score'].'%' : '-' }}</td>
                <td>{{ $row['reasons'] }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="center muted">No learners at risk for these filters.</td></tr>
        @endforelse
    </table>

    <h2>Most-missed questions</h2>
    <table>
        <tr><th>#</th><th>Question</th><th>Topic</th><th class="center">Wrong</th><th class="center">Answered</th><th class="center">Miss rate</th></tr>
        @forelse ($report['most_missed'] as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $row['question'] }}</td>
                <td>{{ $row['topic'] }}</td>
                <td class="center">{{ $row['wrong'] }}</td>
                <td class="center">{{ $row['answered'] }}</td>
                <td class="center">{{ $row['miss_rate'] }}%</td>
            </tr>
        @empty
            <tr><td colspan="6" class="center muted">No missed questions for these filters.</td></tr>
        @endforelse
    </table>
</body>
</html>
