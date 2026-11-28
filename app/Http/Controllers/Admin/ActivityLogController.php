<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Security and activity logs (the "Alert Logs" and "System Activity Logs" of the proposal).
 * Filter by category, severity, user/text and date range; export the filtered log as CSV.
 */
class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        $since = now()->subDay();

        return view('admin.logs.index', [
            'logs' => $this->query($filters)->with('user')->latest('id')->paginate(25)->withQueryString(),
            'filters' => $filters,
            'counts' => ActivityLog::selectRaw('category, COUNT(*) as total')->groupBy('category')->pluck('total', 'category'),
            'last24h' => [
                'failed' => ActivityLog::where('event', 'login.failed')->where('created_at', '>=', $since)->count(),
                'lockouts' => ActivityLog::where('event', 'login.lockout')->where('created_at', '>=', $since)->count(),
                'denied' => ActivityLog::where('event', 'access.denied')->where('created_at', '>=', $since)->count(),
                'alerts' => ActivityLog::where('event', 'recommendation.created')->where('created_at', '>=', $since)->count(),
            ],
        ]);
    }

    public function csv(Request $request): StreamedResponse
    {
        $query = $this->query($this->filters($request))->with('user')->latest('id');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Category', 'Severity', 'Event', 'User', 'Email', 'Description', 'IP address', 'Device']);

            $query->chunk(500, function ($logs) use ($out) {
                foreach ($logs as $log) {
                    fputcsv($out, array_map([ReportController::class, 'csvCell'], [
                        $log->created_at->format('Y-m-d H:i:s'),
                        $log->categoryLabel(),
                        $log->severity,
                        $log->event,
                        $log->user?->name ?? '-',
                        $log->user?->email ?? '-',
                        $log->description,
                        $log->ip_address ?? '-',
                        $log->deviceLabel(),
                    ]));
                }
            });

            fclose($out);
        }, 'securemind-activity-log-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    private function filters(Request $request): array
    {
        $validated = $request->validate([
            'category' => ['nullable', 'in:'.implode(',', array_keys(ActivityLog::CATEGORIES))],
            'severity' => ['nullable', 'in:'.implode(',', array_keys(ActivityLog::SEVERITIES))],
            'search' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        return array_filter($validated, fn ($v) => filled($v));
    }

    private function query(array $filters): Builder
    {
        return ActivityLog::query()
            ->when($filters['category'] ?? null, fn ($q, $c) => $q->where('category', $c))
            ->when($filters['severity'] ?? null, fn ($q, $s) => $q->where('severity', $s))
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where(fn ($q) => $q
                ->where('description', 'like', "%{$s}%")
                ->orWhere('event', 'like', "%{$s}%")
                ->orWhere('ip_address', 'like', "%{$s}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"))))
            ->when($filters['from'] ?? null, fn ($q, $d) => $q->where('created_at', '>=', Carbon::parse($d)->startOfDay()))
            ->when($filters['to'] ?? null, fn ($q, $d) => $q->where('created_at', '<=', Carbon::parse($d)->endOfDay()));
    }
}
