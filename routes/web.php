<?php
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ActivityController::class, 'dashboard'])->name('dashboard');
    Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
    Route::post('/activities/{activity}/update-status', [ActivityController::class, 'updateStatus'])->name('activities.update-status');
    Route::post('/metrics', [ActivityController::class, 'storeMetric'])->name('metrics.store');
    Route::get('/reports', [ActivityController::class, 'reports'])->name('reports');
    Route::get('/', function () { return redirect('/dashboard'); });
});