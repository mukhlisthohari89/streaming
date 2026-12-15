<?php

use App\Http\Controllers\Admin\AdminSessionController;
use App\Http\Controllers\Admin\IptvSourceController;
use App\Http\Controllers\ChannelController;
use App\Http\Controllers\DatabaseHealthController;
use App\Http\Middleware\EnsureSuperAdmin;
use Illuminate\Support\Facades\Route;

Route::view('/', 'tvkita')->name('home');

Route::get('/api/health/database', DatabaseHealthController::class)->name('api.health.database');
Route::get('/api/channels', [ChannelController::class, 'index'])->name('api.channels.index');

Route::prefix('/api/admin')->name('api.admin.')->group(function (): void {
    Route::post('/login', [AdminSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login');

    Route::middleware(['auth', EnsureSuperAdmin::class])->group(function (): void {
        Route::get('/me', [AdminSessionController::class, 'show'])->name('me');
        Route::post('/logout', [AdminSessionController::class, 'destroy'])->name('logout');
        Route::get('/sources', [IptvSourceController::class, 'index'])->name('sources.index');
        Route::post('/sources', [IptvSourceController::class, 'store'])->name('sources.store');
        Route::delete('/sources/{iptvSource}', [IptvSourceController::class, 'destroy'])->name('sources.destroy');
    });
});
