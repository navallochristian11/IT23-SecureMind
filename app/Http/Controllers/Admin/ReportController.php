<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Topic;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Aggregate reports by department, topic and date range, with PDF and CSV export. */
class ReportController extends Controller
{
    public function __construct(private ReportService $reports)
    {
    }

    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        return view('admin.reports.index', [
            'report' => $this->reports->build($filters),
            'filters' => $filters,
            'departments' => Department::orderBy('name')->get(),
            'topics' => Topic::orderBy('id')->get(),
        ]);
    }

    public function pdf(Request $request): Response
    {
        $filters = $this->filters($request);

        return Pdf::loadView('admin.reports.pdf', [
            'report' => $this->reports->build($filters),
            'filterText' => $this->reports->describeFilters($filters),
            'generatedAt' => now(),
        ])->download('securemind-report-'.now()->format('Y-m-d').'.pdf');
    }

    public function csv(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        $report = $this->reports->build($filters);
        $filterText = $this->reports->describeFilters($filters);

        return response()->streamDownload(function () use ($report, $filterText) {
            $out = fopen('php://output', 'w');

            fputcsv($out, ['SecureMind Security Awareness Report']);
            fputcsv($out, [$filterText]);
            fputcsv($out, ['Generated', now()->format('Y-m-d H:i')]);
            fputcsv($out, []);

            fputcsv($out, ['SUMMARY']);
            foreach ($report['summary'] as $key => $value) {
                fputcsv($out, [ucwords(str_replace('_', ' ', $key)), $value]);
            }
            fputcsv($out, []);

            fputcsv($out, ['BY TOPIC']);
            fputcsv($out, ['Topic', 'Completion Rate %', 'Average Score %', 'Quiz Attempts', 'Pass Rate %', 'Unsafe Choices %']);
            foreach ($report['by_topic'] as $row) {
                fputcsv($out, array_values($row));
            }
            fputcsv($out, []);

            fputcsv($out, ['BY DEPARTMENT']);
            fputcsv($out, ['Department', 'Learners', 'Completion Rate %', 'Average Score %']);
            foreach ($report['by_department'] as $row) {
                fputcsv($out, array_values($row));
            }
            fputcsv($out, []);

            fputcsv($out, ['MOST-MISSED QUESTIONS']);
            fputcsv($out, ['Question', 'Topic', 'Wrong Answers', 'Times Answered', 'Miss Rate %']);
            foreach ($report['most_missed'] as $row) {
                fputcsv($out, array_values($row));
            }

            fclose($out);
        }, 'securemind-report-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    /** Read and validate the report filters from the query string. */
    private function filters(Request $request): array
    {
        $validated = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'topic_id' => ['nullable', 'exists:topics,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        return array_filter($validated, fn ($v) => filled($v));
    }
}
