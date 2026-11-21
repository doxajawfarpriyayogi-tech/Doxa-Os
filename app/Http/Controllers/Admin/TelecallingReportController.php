<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CallLog;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TelecallingReportController extends Controller
{
    /**
     * Display the comprehensive Telecalling Operational Analytics & Reports.
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('telecalling.view'), 403, 'Zero-Trust RBAC: Access Denied to Telecalling Reports.');

        $range = $request->query('range', 'all');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $selectedUserId = $request->query('user_id');
        $selectedOutcome = $request->query('outcome');

        $authUser = auth()->user();
        $isSuperAdmin = $authUser->isSuperAdmin() || in_array($authUser->role, ['super_admin', 'admin'], true);

        $query = CallLog::query();

        $allowedAgentIds = [];
        if (!$isSuperAdmin && $authUser->isTeamHead()) {
            $allowedAgentIds = $authUser->getAssignableStaffAndInterns()->pluck('id')->push($authUser->id)->toArray();
            $query->whereIn('user_id', $allowedAgentIds);
            if (!empty($selectedUserId) && $selectedUserId !== 'all' && !in_array((int)$selectedUserId, $allowedAgentIds, true)) {
                $selectedUserId = null;
            }
        } elseif (!$isSuperAdmin && !$authUser->isTeamHead()) {
            $query->where('user_id', $authUser->id);
            $selectedUserId = $authUser->id;
        }

        // 1. Date Range Filtering
        switch ($range) {
            case 'today':
                $query->whereDate('start_time', Carbon::today());
                break;
            case 'yesterday':
                $query->whereDate('start_time', Carbon::yesterday());
                break;
            case 'this_week':
                $query->whereBetween('start_time', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'this_month':
                $query->whereBetween('start_time', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
                break;
            case 'last_month':
                $query->whereBetween('start_time', [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()]);
                break;
            case 'custom':
                if (!empty($startDate) && !empty($endDate)) {
                    $query->whereBetween('start_time', [
                        Carbon::parse($startDate)->startOfDay(),
                        Carbon::parse($endDate)->endOfDay()
                    ]);
                }
                break;
            case 'all':
            default:
                // No date restriction
                break;
        }

        // 2. Caller / Agent Filter
        if (!empty($selectedUserId) && $selectedUserId !== 'all') {
            $query->where('user_id', (int) $selectedUserId);
        }

        // 3. Outcome Filter
        if (!empty($selectedOutcome) && $selectedOutcome !== 'all') {
            $query->where('outcome', $selectedOutcome);
        }

        // 4. Top KPI Metrics
        $totalCalls = (clone $query)->count();

        $connectedCalls = (clone $query)->where(function ($q) {
            $q->where('duration_seconds', '>', 0)
              ->orWhereIn('outcome', ['INTERESTED', 'QUOTATION_REQUESTED', 'FOLLOW_UP_SCHEDULED', 'CONVERTED']);
        })->count();

        $connectRate = $totalCalls > 0 ? round(($connectedCalls / $totalCalls) * 100, 1) : 0;

        $interestedCalls = (clone $query)->whereIn('outcome', ['INTERESTED', 'QUOTATION_REQUESTED', 'CONVERTED'])->count();
        $conversionRate = $totalCalls > 0 ? round(($interestedCalls / $totalCalls) * 100, 1) : 0;

        $totalDurationSeconds = (clone $query)->sum('duration_seconds');
        $avgHandleSeconds = $totalCalls > 0 ? round($totalDurationSeconds / $totalCalls) : 0;

        $scheduledFollowUps = (clone $query)->where('outcome', 'FOLLOW_UP_SCHEDULED')->count();

        // 5. Outcome Breakdown Share
        $outcomeRows = (clone $query)
            ->select('outcome', DB::raw('count(*) as count'), DB::raw('sum(duration_seconds) as total_duration'))
            ->groupBy('outcome')
            ->orderByDesc('count')
            ->get();

        $outcomeConfig = [
            'INTERESTED' => ['label' => 'Interested Prospect', 'color' => '#10B981', 'bg' => '#ECFDF5', 'icon' => 'fa-solid fa-star'],
            'CONVERTED' => ['label' => 'Won / Converted', 'color' => '#6366F1', 'bg' => '#EEF2FF', 'icon' => 'fa-solid fa-trophy'],
            'QUOTATION_REQUESTED' => ['label' => 'Quote Requested', 'color' => '#8B5CF6', 'bg' => '#F5F3FF', 'icon' => 'fa-solid fa-file-invoice'],
            'FOLLOW_UP_SCHEDULED' => ['label' => 'Follow-up Scheduled', 'color' => '#F59E0B', 'bg' => '#FFFBEB', 'icon' => 'fa-regular fa-calendar-check'],
            'BUSY_CALL_LATER' => ['label' => 'Busy / Call Later', 'color' => '#EC4899', 'bg' => '#FDF2F8', 'icon' => 'fa-solid fa-clock-rotate-left'],
            'NOT_REACHABLE' => ['label' => 'Not Reachable', 'color' => '#64748B', 'bg' => '#F8FAFC', 'icon' => 'fa-solid fa-phone-slash'],
            'WRONG_NUMBER' => ['label' => 'Wrong Number', 'color' => '#94A3B8', 'bg' => '#F1F5F9', 'icon' => 'fa-solid fa-triangle-exclamation'],
            'NOT_INTERESTED' => ['label' => 'Not Interested', 'color' => '#EF4444', 'bg' => '#FEF2F2', 'icon' => 'fa-solid fa-ban'],
        ];

        $outcomeStats = [];
        foreach ($outcomeRows as $row) {
            $pct = $totalCalls > 0 ? round(($row->count / $totalCalls) * 100, 1) : 0;
            $cfg = $outcomeConfig[$row->outcome] ?? [
                'label' => ucwords(str_replace('_', ' ', strtolower($row->outcome))),
                'color' => '#64748B',
                'bg'    => '#F8FAFC',
                'icon'  => 'fa-solid fa-phone'
            ];

            $outcomeStats[] = [
                'outcome'       => $row->outcome,
                'label'         => $cfg['label'],
                'color'         => $cfg['color'],
                'bg'            => $cfg['bg'],
                'icon'          => $cfg['icon'],
                'count'         => $row->count,
                'percent'       => $pct,
                'total_seconds' => $row->total_duration ?? 0,
            ];
        }

        // 6. Agent / Telecaller Performance Leaderboard
        $agentStats = (clone $query)
            ->select('user_id', DB::raw('count(*) as calls_count'), DB::raw('sum(duration_seconds) as total_seconds'))
            ->groupBy('user_id')
            ->orderByDesc('calls_count')
            ->with('user')
            ->get()
            ->map(function ($row) use ($range, $startDate, $endDate) {
                $user = $row->user;
                $userQuery = CallLog::where('user_id', $row->user_id);

                if ($range === 'today') {
                    $userQuery->whereDate('start_time', Carbon::today());
                } elseif ($range === 'yesterday') {
                    $userQuery->whereDate('start_time', Carbon::yesterday());
                } elseif ($range === 'this_week') {
                    $userQuery->whereBetween('start_time', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                } elseif ($range === 'this_month') {
                    $userQuery->whereBetween('start_time', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
                } elseif ($range === 'custom' && !empty($startDate) && !empty($endDate)) {
                    $userQuery->whereBetween('start_time', [Carbon::parse($startDate)->startOfDay(), Carbon::parse($endDate)->endOfDay()]);
                }

                $interested = (clone $userQuery)->whereIn('outcome', ['INTERESTED', 'QUOTATION_REQUESTED', 'CONVERTED'])->count();
                $connected = (clone $userQuery)->where(function ($q) {
                    $q->where('duration_seconds', '>', 0)
                      ->orWhereIn('outcome', ['INTERESTED', 'QUOTATION_REQUESTED', 'FOLLOW_UP_SCHEDULED', 'CONVERTED']);
                })->count();

                $convRate = $row->calls_count > 0 ? round(($interested / $row->calls_count) * 100, 1) : 0;

                $mins = floor(($row->total_seconds ?? 0) / 60);
                $talkTimeFormatted = $mins >= 60 ? floor($mins / 60) . 'h ' . ($mins % 60) . 'm' : $mins . ' mins';

                return [
                    'user'                => $user,
                    'calls_count'         => $row->calls_count,
                    'connected_count'     => $connected,
                    'interested_count'    => $interested,
                    'conversion_rate'     => $convRate,
                    'talk_time_formatted' => $talkTimeFormatted,
                ];
            });

        // 7. Paginated Call Logs Ledger
        $callLogs = (clone $query)
            ->with(['lead', 'user'])
            ->latest('start_time')
            ->paginate(15)
            ->withQueryString();

        // 8. Available Agents for filter dropdown
        $agentsQuery = User::where('is_active', true)
            ->where(function ($q) {
                $q->whereHas('callLogs')
                  ->orWhere('role', 'like', '%telecall%')
                  ->orWhere('role', 'like', '%sales%')
                  ->orWhere('role', 'super_admin');
            });

        if (!$isSuperAdmin && $authUser->isTeamHead()) {
            $agentsQuery->whereIn('id', $allowedAgentIds);
        } elseif (!$isSuperAdmin && !$authUser->isTeamHead()) {
            $agentsQuery->where('id', $authUser->id);
        }

        $agents = $agentsQuery->orderBy('name')->get(['id', 'name', 'role']);

        // Time formatters for top cards
        $totalMins = floor($totalDurationSeconds / 60);
        $totalTalkFormatted = $totalMins >= 60 ? floor($totalMins / 60) . 'h ' . ($totalMins % 60) . 'm' : $totalMins . 'm';

        $avgMins = floor($avgHandleSeconds / 60);
        $avgSecs = $avgHandleSeconds % 60;
        $avgTalkFormatted = sprintf('%02d:%02d', $avgMins, $avgSecs);

        return view('admin.reports.telecalling', compact(
            'range',
            'startDate',
            'endDate',
            'selectedUserId',
            'selectedOutcome',
            'totalCalls',
            'connectedCalls',
            'connectRate',
            'interestedCalls',
            'conversionRate',
            'totalTalkFormatted',
            'avgTalkFormatted',
            'scheduledFollowUps',
            'outcomeStats',
            'agentStats',
            'callLogs',
            'agents',
            'outcomeConfig'
        ));
    }

    /**
     * Export Telecalling Call Logs Report as CSV.
     */
    public function export(Request $request)
    {
        abort_unless(auth()->user()->isSuperAdmin() || (auth()->user()->hasPermission('telecalling.view') && auth()->user()->hasPermission('report.export')), 403, 'Zero-Trust RBAC: Access Denied to Export Reports.');

        $range = $request->query('range', 'all');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $selectedUserId = $request->query('user_id');
        $selectedOutcome = $request->query('outcome');

        $query = CallLog::with(['lead', 'user']);

        switch ($range) {
            case 'today':
                $query->whereDate('start_time', Carbon::today());
                break;
            case 'yesterday':
                $query->whereDate('start_time', Carbon::yesterday());
                break;
            case 'this_week':
                $query->whereBetween('start_time', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'this_month':
                $query->whereBetween('start_time', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
                break;
            case 'last_month':
                $query->whereBetween('start_time', [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()]);
                break;
            case 'custom':
                if (!empty($startDate) && !empty($endDate)) {
                    $query->whereBetween('start_time', [
                        Carbon::parse($startDate)->startOfDay(),
                        Carbon::parse($endDate)->endOfDay()
                    ]);
                }
                break;
            case 'all':
            default:
                break;
        }

        if (!empty($selectedUserId) && $selectedUserId !== 'all') {
            $query->where('user_id', (int) $selectedUserId);
        }

        if (!empty($selectedOutcome) && $selectedOutcome !== 'all') {
            $query->where('outcome', $selectedOutcome);
        }

        $fileName = "telecalling_report_" . date('Y-m-d_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Call ID',
                'Call Date & Time',
                'Lead Name',
                'Company Name',
                'Phone Number',
                'Lead Source',
                'Agent Name',
                'Agent Role',
                'Duration (Seconds)',
                'Duration (MM:SS)',
                'Call Outcome',
                'Call Notes',
                'Has Recording'
            ]);

            $query->latest('start_time')->chunk(200, function ($calls) use ($handle) {
                foreach ($calls as $c) {
                    $mins = floor(($c->duration_seconds ?? 0) / 60);
                    $secs = ($c->duration_seconds ?? 0) % 60;
                    $durationMmSs = sprintf('%02d:%02d', $mins, $secs);

                    fputcsv($handle, [
                        $c->id,
                        $c->start_time ? $c->start_time->format('Y-m-d H:i:s') : ($c->created_at ? $c->created_at->format('Y-m-d H:i:s') : 'N/A'),
                        $c->lead?->name ?? 'Unknown Lead',
                        $c->lead?->company_name ?? 'N/A',
                        $c->lead?->phone ?? 'N/A',
                        $c->lead?->source ?? 'N/A',
                        $c->user?->name ?? 'Unknown Agent',
                        $c->user?->role ?? 'N/A',
                        $c->duration_seconds ?? 0,
                        $durationMmSs,
                        $c->outcome ?? 'N/A',
                        $c->call_notes ?? '',
                        !empty($c->recording_file_path) ? 'Yes' : 'No'
                    ]);
                }
            });

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
