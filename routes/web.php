<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MooraCalculationController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\UsageLogController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('auth.login');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard ringkasan
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pencatatan pemakaian sparepart (menu terpisah)
    Route::middleware('can:manage-procurement')->group(function (): void {
        Route::get('/usage-logs', [UsageLogController::class, 'index'])->name('usage-logs.index');
        Route::post('/usage-logs', [UsageLogController::class, 'store'])->name('usage-logs.store');
        Route::delete('/usage-logs/{usageLog}', [UsageLogController::class, 'destroy'])->name('usage-logs.destroy');
    });

    // Input Data Sparepart (Staf Pengadaan)
    Route::middleware('can:manage-procurement')->group(function (): void {
        Route::get('/spareparts', [SparepartController::class, 'index'])->name('spareparts.index');
        Route::post('/spareparts', [SparepartController::class, 'store'])->name('spareparts.store');
        Route::put('/spareparts/{sparepart}', [SparepartController::class, 'update'])->name('spareparts.update');
        Route::delete('/spareparts/{sparepart}', [SparepartController::class, 'destroy'])->name('spareparts.destroy');

        // Pengaturan Kriteria, Bobot & Nilai Kritikalitas (Staf Pengadaan)
        Route::get('/criteria', [CriteriaController::class, 'index'])->name('criteria.index');
        Route::put('/criteria', [CriteriaController::class, 'update'])->name('criteria.update');

        // Eksekusi Perhitungan MOORA (Staf Pengadaan)
        Route::post('/moora/calculate', [MooraCalculationController::class, 'store'])->name('moora.calculate');
    });

    // Perhitungan MOORA, Hasil Prioritas, Riwayat & Ekspor
    Route::get('/moora', [MooraCalculationController::class, 'index'])->name('moora.index');
    Route::get('/results', [MooraCalculationController::class, 'results'])->name('results.index');
    Route::get('/history', [MooraCalculationController::class, 'history'])->name('history.index');
    Route::get('/calculations/{calculation}/export', [MooraCalculationController::class, 'export'])->name('calculations.export');
});
