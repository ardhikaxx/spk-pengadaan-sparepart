<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', fn () => view('auth.login'))->name('login');
Route::get('/dashboard', fn () => view('dashboard.index'))->name('dashboard');

Route::prefix('master')->name('master.')->group(function () {
    Route::get('/spareparts', fn () => view('master.spareparts'))->name('spareparts');
    Route::get('/spareparts/{code}', fn (string $code) => view('master.sparepart-detail', ['code' => $code]))->name('spareparts.detail');
    Route::get('/criteria', fn () => view('master.criteria'))->name('criteria');
    Route::get('/weights', fn () => view('master.weights'))->name('weights');
    Route::get('/alternatives', fn () => view('master.alternatives'))->name('alternatives');
});

Route::prefix('sap')->name('sap.')->group(function () {
    Route::get('/summary', fn () => view('sap.summary'))->name('summary');
    Route::get('/materials', fn () => view('sap.materials'))->name('materials');
    Route::get('/stock', fn () => view('sap.stock'))->name('stock');
    Route::get('/consumption', fn () => view('sap.consumption'))->name('consumption');
    Route::get('/purchasing', fn () => view('sap.purchasing'))->name('purchasing');
});

Route::prefix('moora')->name('moora.')->group(function () {
    Route::get('/process', fn () => view('moora.process'))->name('process');
    Route::get('/matrix', fn () => view('moora.matrix'))->name('matrix');
    Route::get('/normalization', fn () => view('moora.normalization'))->name('normalization');
    Route::get('/optimization', fn () => view('moora.optimization'))->name('optimization');
});

Route::prefix('results')->name('results.')->group(function () {
    Route::get('/', fn () => view('results.index'))->name('index');
    Route::get('/{altCode}', fn (string $altCode) => view('results.detail', ['altCode' => $altCode]))->name('detail');
});

Route::prefix('procurement')->name('procurement.')->group(function () {
    Route::get('/recommendations', fn () => view('procurement.recommendations'))->name('recommendations');
    Route::get('/list', fn () => view('procurement.list'))->name('list');
    Route::get('/detail/{id}', fn (string $id) => view('procurement.detail', ['id' => $id]))->name('detail');
    Route::get('/history', fn () => view('procurement.history'))->name('history');
});

Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/moora', fn () => view('reports.moora'))->name('moora');
    Route::get('/priority', fn () => view('reports.priority'))->name('priority');
    Route::get('/sap', fn () => view('reports.sap'))->name('sap');
});

Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/profile', fn () => view('settings.profile'))->name('profile');
    Route::get('/system', fn () => view('settings.system'))->name('system');
    Route::get('/activity', fn () => view('settings.activity'))->name('activity');
});
