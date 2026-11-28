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
    public function __construct(private ReportService $reports) {}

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
        ])->setOption('isFontSubsettingEnabled', true)->download('securemind-report-'.now()->format('Y-m-d').'.pdf');
    }

    public function csv(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        $report = $this->reports->build($filters);
        $filterText = $this->reports->describeFilters($filters);

        return response()->streamDownload(function () use ($report, $filterText) {
            $out = fopen('php://output', 'w');
            $put = fn (array $row) => fputcsv($out, array_map([self::class, 'csvCell'], $row));

            $put(['SecureMind Security Awareness Report']);
            $put([$filterText]);
            $put(['Generated', now()->format('Y-m-d H:i')]);
            $put([]);

            $put(['SUMMARY']);
            foreach ($report['summary'] as $key => $value) {
                $put([ucwords(str_replace('_', ' ', $key)), $value]);
            }
            $put([]);

            $put(['BY TOPIC']);
            $put(['Topic', 'Completion Rate %', 'Average Score %', 'Quiz Attempts', 'Pass Rate %', 'Unsafe Choices %']);
            foreach ($report['by_topic'] as $row) {
                $put(array_values($row));
            }
            $put([]);

            $put(['BY DEPARTMENT']);
            $put(['Department', 'Learners', 'Completion Rate %', 'Average Score %']);
            foreach ($report['by_department'] as $row) {
                $put(array_values($row));
            }
            $put([]);

            $put(['MOST-MISSED QUESTIONS']);
            $put(['Question', 'Topic', 'Wrong Answers', 'Times Answered', 'Miss Rate %']);
            foreach ($report['most_missed'] as $row) {
                $put(array_values($row));
            }
            $put([]);

            $put(['AT-RISK LEARNERS']);
            $put(['Learner', 'Department', 'Pending Follow-up Topics', 'Average Quiz Score %', 'Why']);
            foreach ($report['at_risk'] as $row) {
                $put(array_values($row));
            }

            fclose($out);
        }, 'securemind-report-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * CSV/formula injection protection: a cell that starts with = + - @ (or a tab/CR) would run as a
     * formula in Excel. Learner names are typed by users at registration, so such cells are prefixed with '.
     */
    public static function csvCell(mixed $value): mixed
    {
        if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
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
