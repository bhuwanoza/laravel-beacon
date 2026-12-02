<?php

use Illuminate\Support\Facades\Route;
use LaravelBeacon\Http\BeaconController;

Route::get(trim(config('beacon.path'), '/').'/{key}/{action?}', BeaconController::class)
    ->where('action', 'up')
    ->middleware(['web', 'throttle:'.(int) config('beacon.throttle').',1'])
    ->name('beacon');
