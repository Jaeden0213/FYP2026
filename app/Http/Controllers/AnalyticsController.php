<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Subtask;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    private function filteredTasks(Request $request)
    {
        $query = Task::where('user_id', auth()->id());

        if ($request->filled('from')) {
            $query->whereDate('due_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('due_date', '<=', $request->to);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        return $query;
    }

    public function overviewData(Request $request)
    {
        $tasks = $this->filteredTasks($request);

        $totalTasks = (clone $tasks)->count();
        $completedTasks = (clone $tasks)->where('status', 'completed')->count();
        $pendingTasks = (clone $tasks)->whereIn('status', ['pending', 'in_progress'])->count();

        $completionPercentage = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100, 1)
            : 0;

        // This Week at a Glance
        $weekStart = now()->copy()->startOfWeek();
        $weekEnd = now()->copy()->endOfWeek();

        $tasksCompletedThisWeek = Task::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->whereBetween('updated_at', [$weekStart, $weekEnd])
            ->count();

        $tasksDueThisWeek = Task::where('user_id', auth()->id())
            ->whereBetween('due_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->count();

        $overdueTasks = Task::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'in_progress'])
            ->whereDate('due_date', '<', now()->toDateString())
            ->count();

        $pointsEarnedThisWeek = Task::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->whereBetween('updated_at', [$weekStart, $weekEnd])
            ->sum('points');

        // Last 7 days completed
        $rawLast7 = Task::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->whereBetween('updated_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->selectRaw('DATE(updated_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day');

        $last7Labels = [];
        $last7Data = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i)->toDateString();
            $last7Labels[] = Carbon::parse($day)->format('D');
            $last7Data[] = $rawLast7[$day] ?? 0;
        }

        // On-time vs late
        $completedWithDueDate = Task::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->whereNotNull('due_date')
            ->get();

        $onTime = $completedWithDueDate->filter(function ($task) {
            return Carbon::parse($task->updated_at)
                ->lte(Carbon::parse($task->due_date)->endOfDay());
        })->count();

        $late = $completedWithDueDate->filter(function ($task) {
            return Carbon::parse($task->updated_at)
                ->gt(Carbon::parse($task->due_date)->endOfDay());
        })->count();

        return response()->json([
            'kpis' => [
                'total_tasks' => $totalTasks,
                'completed_tasks' => $completedTasks,
                'pending_tasks' => $pendingTasks,
                'completion_percentage' => $completionPercentage,
            ],
            'week_glance' => [
                'completed_this_week' => $tasksCompletedThisWeek,
                'due_this_week' => $tasksDueThisWeek,
                'overdue_tasks' => $overdueTasks,
                'points_this_week' => $pointsEarnedThisWeek,
            ],
            'last7CompletedChart' => [
                'labels' => $last7Labels,
                'data' => $last7Data,
            ],
            'onTimeLateChart' => [
                'labels' => ['On Time', 'Late'],
                'data' => [$onTime, $late],
            ],
        ]);
    }

    public function chartsData(Request $request)
    {
        $tasks = $this->filteredTasks($request);

        $from = $request->filled('from')
            ? Carbon::parse($request->from)->startOfDay()
            : now()->subDays(6)->startOfDay();

        $to = $request->filled('to')
            ? Carbon::parse($request->to)->endOfDay()
            : now()->endOfDay();

        // Completed vs Pending trend
        $completedRaw = (clone $tasks)
            ->where('status', 'completed')
            ->whereBetween('updated_at', [$from, $to])
            ->selectRaw('DATE(updated_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $pendingRaw = (clone $tasks)
            ->whereIn('status', ['pending', 'in_progress'])
            ->whereBetween('due_date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('DATE(due_date) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $labels = [];
        $completedTrend = [];
        $pendingTrend = [];

        $cursor = $from->copy();
        while ($cursor->lte($to)) {
            $day = $cursor->toDateString();
            $labels[] = $cursor->format('M d');
            $completedTrend[] = $completedRaw[$day] ?? 0;
            $pendingTrend[] = $pendingRaw[$day] ?? 0;
            $cursor->addDay();
        }

        // Points trend
        $pointsRaw = (clone $tasks)
            ->where('status', 'completed')
            ->whereBetween('updated_at', [$from, $to])
            ->selectRaw('DATE(updated_at) as day, SUM(points) as total_points')
            ->groupBy('day')
            ->pluck('total_points', 'day');

        $pointsTrend = [];
        $cursor = $from->copy();
        while ($cursor->lte($to)) {
            $day = $cursor->toDateString();
            $pointsTrend[] = (int) ($pointsRaw[$day] ?? 0);
            $cursor->addDay();
        }

        // Total tasks by category
        $tasksByCategory = (clone $tasks)
            ->select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->orderByRaw("FIELD(category, 'assignment', 'study', 'exercise', 'chores')")
            ->get();

        // Total tasks by priority
        $tasksByPriority = (clone $tasks)
            ->select('priority', DB::raw('COUNT(*) as total'))
            ->groupBy('priority')
            ->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
            ->get();

        // Peak productivity hours
        $hourRaw = (clone $tasks)
            ->where('status', 'completed')
            ->selectRaw('HOUR(updated_at) as hour_slot, COUNT(*) as total')
            ->groupBy('hour_slot')
            ->pluck('total', 'hour_slot');

        $hourLabels = [];
        $hourData = [];
        for ($h = 0; $h < 24; $h++) {
            $hourLabels[] = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
            $hourData[] = $hourRaw[$h] ?? 0;
        }

        // Subtask completion
        $totalSubtasks = Subtask::whereHas('task', function ($q) use ($request) {
            $q->where('user_id', auth()->id());

            if ($request->filled('category')) {
                $q->where('category', $request->category);
            }
            if ($request->filled('status')) {
                $q->where('status', $request->status);
            }
            if ($request->filled('from')) {
                $q->whereDate('due_date', '>=', $request->from);
            }
            if ($request->filled('to')) {
                $q->whereDate('due_date', '<=', $request->to);
            }
        })->count();

        $completedSubtasks = Subtask::where('status', 'completed')
            ->whereHas('task', function ($q) use ($request) {
                $q->where('user_id', auth()->id());

                if ($request->filled('category')) {
                    $q->where('category', $request->category);
                }
                if ($request->filled('status')) {
                    $q->where('status', $request->status);
                }
                if ($request->filled('from')) {
                    $q->whereDate('due_date', '>=', $request->from);
                }
                if ($request->filled('to')) {
                    $q->whereDate('due_date', '<=', $request->to);
                }
            })->count();

        $subtaskRate = $totalSubtasks > 0
            ? round(($completedSubtasks / $totalSubtasks) * 100, 1)
            : 0;

        return response()->json([
            'completedVsPending' => [
                'labels' => $labels,
                'completed' => $completedTrend,
                'pending' => $pendingTrend,
            ],
            'pointsTrend' => [
                'labels' => $labels,
                'data' => $pointsTrend,
            ],
            'tasksByCategory' => [
                'labels' => $tasksByCategory->pluck('category')->map(fn($x) => ucfirst($x))->values(),
                'data' => $tasksByCategory->pluck('total')->values(),
            ],
            'tasksByPriority' => [
                'labels' => $tasksByPriority->pluck('priority')->map(fn($x) => ucfirst($x))->values(),
                'data' => $tasksByPriority->pluck('total')->values(),
            ],
            'productivityHours' => [
                'labels' => $hourLabels,
                'data' => $hourData,
            ],
            'subtasks' => [
                'total' => $totalSubtasks,
                'completed' => $completedSubtasks,
                'rate' => $subtaskRate,
            ],
        ]);
    }

    public function historicalWeekData(Request $request)
    {
        $weekOffset = (int) $request->input('week_offset', 0);

        $startOfWeek = now()->startOfWeek()->addWeeks($weekOffset);
        $endOfWeek = now()->endOfWeek()->addWeeks($weekOffset);

        $query = Task::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->whereBetween('updated_at', [$startOfWeek, $endOfWeek]);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $raw = $query->selectRaw('DATE(updated_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $labels = [];
        $counts = [];

        $cursor = $startOfWeek->copy();
        while ($cursor->lte($endOfWeek)) {
            $day = $cursor->toDateString();
            $labels[] = $cursor->format('D');
            $counts[] = $raw[$day] ?? 0;
            $cursor->addDay();
        }

        return response()->json([
            'week_label' => $startOfWeek->format('M d') . ' - ' . $endOfWeek->format('M d, Y'),
            'labels' => $labels,
            'counts' => $counts,
        ]);
    }

   public function insightsData(Request $request)
{
    $userId = auth()->id();

    // --- collect stats ---
    $tasks     = Task::where('user_id', $userId);
    $total     = (clone $tasks)->count();
    $completed = (clone $tasks)->where('status', 'completed')->count();
    $pending   = (clone $tasks)->whereIn('status', ['pending', 'in_progress'])->count();
    $overdue   = (clone $tasks)->whereIn('status', ['pending', 'in_progress'])
                    ->whereDate('due_date', '<', now()->toDateString())
                    ->count();

    $completionRate = $total > 0 ? round(($completed / $total) * 100, 1) : 0;

    // on-time vs late
    $completedWithDue = Task::where('user_id', $userId)
        ->where('status', 'completed')
        ->whereNotNull('due_date')
        ->get();

    $onTime = $completedWithDue->filter(fn($t) =>
        Carbon::parse($t->updated_at)->lte(Carbon::parse($t->due_date)->endOfDay())
    )->count();

    $late = $completedWithDue->filter(fn($t) =>
        Carbon::parse($t->updated_at)->gt(Carbon::parse($t->due_date)->endOfDay())
    )->count();

    // this week
    $weekStart = now()->startOfWeek();
    $weekEnd   = now()->endOfWeek();

    $weekCompleted = Task::where('user_id', $userId)
        ->where('status', 'completed')
        ->whereBetween('updated_at', [$weekStart, $weekEnd])
        ->count();

    $weekPoints = Task::where('user_id', $userId)
        ->where('status', 'completed')
        ->whereBetween('updated_at', [$weekStart, $weekEnd])
        ->sum('points');

    // --- build payload for AI ---
    $stats = [
        'student_name' => auth()->user()->name,
        'range' => [
            'from' => $request->filled('from') ? $request->from : now()->subDays(6)->toDateString(),
            'to'   => $request->filled('to')   ? $request->to   : now()->toDateString(),
        ],
        'kpis' => [
            'total_tasks'           => $total,
            'completed_tasks'       => $completed,
            'pending_tasks'         => $pending,
            'completion_percentage' => $completionRate,
        ],
        'overdue' => $overdue,
        'behaviour' => [
            'on_time_completions' => $onTime,
            'late_completions'    => $late,
            'completed_this_week' => $weekCompleted,
            'points_this_week'    => $weekPoints,
        ],
    ];

    // --- rule-based fallback ---
    $ruleInsights = [];
    $ruleInsights[] = "<strong>Completion rate:</strong> {$completionRate}% of your tasks are completed.";
    $ruleInsights[] = "<strong>Pending tasks:</strong> You currently have {$pending} pending or in-progress task(s).";
    if ($overdue > 0) {
        $ruleInsights[] = "<strong>Deadline alert:</strong> You have {$overdue} overdue task(s). Focus on high-priority overdue items first.";
    }
    if ($late > $onTime) {
        $ruleInsights[] = "<strong>Timing pattern:</strong> You complete more tasks late than on time. Try breaking work into smaller subtasks earlier.";
    }

    // --- call AI ---
    $ai       = \App\Services\AiInsightsService::generateInsights($stats);
    $insights = !empty($ai['insights']) ? $ai['insights'] : $ruleInsights;

    return response()->json(['insights' => $insights]);
}
}