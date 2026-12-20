<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExportCalculationRequest;
use App\Models\MooraCalculation;
use App\Services\MooraCalculator;
use App\Services\MooraPdfExporter;
use App\Services\MooraXlsxExporter;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MooraCalculationController extends Controller
{
    public function index(Request $request): View
    {
        $calculation = $this->resolveCalculation($request);
        $latestId = MooraCalculation::query()->orderByDesc('calculated_at')->orderByDesc('id')->value('id');

        return view('moora.index', [
            'calculation' => $calculation,
            'isHistorical' => $calculation !== null && $latestId !== null && $calculation->id !== $latestId,
        ]);
    }

    public function results(Request $request): View
    {
        $calculation = $this->resolveCalculation($request);
        $latestId = MooraCalculation::query()->orderByDesc('calculated_at')->orderByDesc('id')->value('id');

        return view('results.index', [
            'calculation' => $calculation,
            'isHistorical' => $calculation !== null && $latestId !== null && $calculation->id !== $latestId,
        ]);
    }

    public function history(Request $request): View
    {
        $calculations = MooraCalculation::query()
            ->orderByDesc('calculated_at')
            ->orderByDesc('id')
            ->get();

        $selectedCalculation = null;
        if ($request->filled('selected')) {
            $selectedCalculation = $calculations->firstWhere('id', $request->integer('selected'));
        }
        $selectedCalculation ??= $calculations->first();

        return view('history.index', [
            'calculations' => $calculations,
            'selectedCalculation' => $selectedCalculation,
        ]);
    }

    public function store(Request $request, MooraCalculator $calculator): RedirectResponse
    {
        Gate::authorize('manage-procurement');

        try {
            $calculation = $calculator->calculateAndPersist(
                user: $request->user(),
                notes: $request->string('notes')->toString() ?: null,
            );
        } catch (DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $redirectMap = [
            'moora' => 'moora.index',
            'history' => 'history.index',
            'results' => 'results.index',
        ];
        $target = $redirectMap[$request->string('redirect_to')->toString()] ?? 'results.index';

        return redirect()
            ->route($target, $target === 'history.index' ? [] : ['calculation' => $calculation->id])
            ->with('success', 'Perhitungan MOORA berhasil dijalankan dan disimpan ke riwayat.');
    }

    public function export(
        ExportCalculationRequest $request,
        MooraCalculation $calculation,
        MooraXlsxExporter $xlsxExporter,
        MooraPdfExporter $pdfExporter,
    ): Response {
        $format = $request->string('format')->toString();
        $includeRanking = $request->has('include_ranking') ? $request->boolean('include_ranking') : true;
        $includeDetails = $request->has('include_details') ? $request->boolean('include_details') : true;

        if (! $includeRanking && ! $includeDetails) {
            $includeRanking = true;
        }

        $dateSuffix = $calculation->calculated_at->timezone('Asia/Jakarta')->format('Y-m-d');

        if ($format === 'pdf') {
            $binary = $pdfExporter->generate($calculation, $includeRanking, $includeDetails);

            return response($binary, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="SPK-MOORA-Prioritas-'.$dateSuffix.'.pdf"',
                'Cache-Control' => 'private, max-age=0, must-revalidate',
            ]);
        }

        $binary = $xlsxExporter->generate($calculation, $includeRanking, $includeDetails);

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="SPK-MOORA-Prioritas-'.$dateSuffix.'.xlsx"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    private function resolveCalculation(Request $request): ?MooraCalculation
    {
        if ($request->filled('calculation')) {
            return MooraCalculation::query()
                ->with(['items', 'rankedItems'])
                ->findOrFail($request->integer('calculation'));
        }

        return MooraCalculation::query()
            ->with(['items', 'rankedItems'])
            ->orderByDesc('calculated_at')
            ->orderByDesc('id')
            ->first();
    }
}
