<?php

namespace App\Http\Controllers;

use App\Models\MooraCalculation;
use App\Models\Sparepart;
use App\Models\UsageLog;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $usageSummary = Sparepart::query()
            ->orderByDesc('annual_usage')
            ->orderBy('description')
            ->get();

        $totalUsage12Months = (int) $usageSummary->sum('annual_usage');
        $maxUsage = max(1, (int) ($usageSummary->max('annual_usage') ?? 1));

        $latestCalculation = MooraCalculation::query()
            ->with(['rankedItems' => fn ($query) => $query->limit(3)])
            ->orderByDesc('calculated_at')
            ->orderByDesc('id')
            ->first();

        $recentUsageLogs = UsageLog::query()
            ->with('sparepart')
            ->orderByDesc('usage_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard.index', [
            'usageSummary' => $usageSummary,
            'totalUsage12Months' => $totalUsage12Months,
            'maxUsage' => $maxUsage,
            'latestCalculation' => $latestCalculation,
            'topPriorities' => $latestCalculation?->rankedItems ?? collect(),
            'recentUsageLogs' => $recentUsageLogs,
        ]);
    }
}
