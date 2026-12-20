<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUsageLogRequest;
use App\Models\Sparepart;
use App\Models\UsageLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UsageLogController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage-procurement');

        $selectedSparepartId = $request->integer('sparepart_id') ?: null;

        $usageLogs = UsageLog::query()
            ->with('sparepart')
            ->when($selectedSparepartId !== null, fn ($query) => $query->where('sparepart_id', $selectedSparepartId))
            ->orderByDesc('usage_date')
            ->orderByDesc('id')
            ->get();

        $spareparts = Sparepart::query()
            ->orderBy('description')
            ->get(['id', 'material_number', 'description', 'annual_usage']);

        $totalUsage12Months = (int) $spareparts->sum('annual_usage');
        $totalLogEntries = UsageLog::query()->count();
        $topUsedSparepart = $spareparts->sortByDesc('annual_usage')->first();

        return view('usage-logs.index', [
            'usageLogs' => $usageLogs,
            'spareparts' => $spareparts,
            'selectedSparepartId' => $selectedSparepartId,
            'totalUsage12Months' => $totalUsage12Months,
            'totalLogEntries' => $totalLogEntries,
            'topUsedSparepart' => $topUsedSparepart,
        ]);
    }

    public function store(StoreUsageLogRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $usageDate = Carbon::parse($validated['usage_date']);

        DB::transaction(function () use ($validated, $usageDate, $request): void {
            UsageLog::query()->create([
                'sparepart_id' => $validated['sparepart_id'],
                'recorded_by' => $request->user()?->id,
                'usage_date' => $usageDate->toDateString(),
                'quantity' => (int) $validated['quantity'],
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($usageDate->greaterThanOrEqualTo(today()->subMonths(12))) {
                Sparepart::query()
                    ->whereKey($validated['sparepart_id'])
                    ->increment('annual_usage', (int) $validated['quantity']);
            }
        });

        return redirect()
            ->route('usage-logs.index')
            ->with('success', 'Catatan pemakaian sparepart berhasil disimpan.');
    }

    public function destroy(UsageLog $usageLog): RedirectResponse
    {
        Gate::authorize('manage-procurement');

        DB::transaction(function () use ($usageLog): void {
            if ($usageLog->usage_date->greaterThanOrEqualTo(today()->subMonths(12))) {
                $sparepart = Sparepart::query()->lockForUpdate()->find($usageLog->sparepart_id);
                if ($sparepart !== null) {
                    $sparepart->update([
                        'annual_usage' => max(0, $sparepart->annual_usage - $usageLog->quantity),
                    ]);
                }
            }

            $usageLog->delete();
        });

        return redirect()
            ->route('usage-logs.index')
            ->with('success', 'Catatan pemakaian berhasil dihapus.');
    }
}
