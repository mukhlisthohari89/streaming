<?php

use App\Http\Controllers\ChannelController;
use App\Http\Controllers\DatabaseHealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health/database', DatabaseHealthController::class)->name('health.database');
Route::get('/channels', [ChannelController::class, 'index'])->name('channels.index');
