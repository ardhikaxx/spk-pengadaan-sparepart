<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCriteriaAndCriticalityRequest;
use App\Models\Criterion;
use App\Models\Sparepart;
use App\Services\MooraCalculator;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CriteriaController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-procurement');

        $criteria = Criterion::query()->ordered()->get();
        $spareparts = Sparepart::query()->orderBy('id')->get();
        $totalWeight = (float) $criteria->sum('weight');

        return view('criteria.index', [
            'criteria' => $criteria,
            'spareparts' => $spareparts,
            'totalWeight' => $totalWeight,
        ]);
    }

    public function update(
        UpdateCriteriaAndCriticalityRequest $request,
        MooraCalculator $calculator,
    ): RedirectResponse {
        $validated = $request->validated();

        DB::transaction(function () use ($validated): void {
            foreach ($validated['criteria'] as $criterionData) {
                Criterion::query()
                    ->whereKey($criterionData['id'])
                    ->update([
                        'type' => $criterionData['type'],
                        'weight' => round((float) $criterionData['weight'], 2),
                    ]);
            }

            foreach ($validated['criticality'] ?? [] as $sparepartId => $score) {
                Sparepart::query()
                    ->whereKey((int) $sparepartId)
                    ->update(['criticality' => (int) $score]);
            }
        });

        if ($request->boolean('calculate_after')) {
            try {
                $calculation = $calculator->calculateAndPersist($request->user());
            } catch (DomainException $exception) {
                return redirect()
                    ->route('criteria.index')
                    ->with('error', $exception->getMessage());
            }

            return redirect()
                ->route('results.index', ['calculation' => $calculation->id])
                ->with('success', 'Kriteria, bobot, dan kritikalitas disimpan. Perhitungan MOORA selesai dan tersimpan ke riwayat.');
        }

        return redirect()
            ->route('criteria.index')
            ->with('success', 'Pengaturan kriteria, bobot, dan nilai kritikalitas berhasil disimpan.');
    }
}
