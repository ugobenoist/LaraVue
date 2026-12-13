<?php

use App\Http\Controllers\Api\PlaylistController;
use App\Http\Controllers\Api\TrackController;
use App\Http\Middleware\CheckApiKey;
use Illuminate\Support\Facades\Route;

Route::middleware(CheckApiKey::class)->group(function () {
    Route::get('/tracks', [TrackController::class, 'index']);
    Route::get('/playlists', [PlaylistController::class, 'index']);
    Route::get('/playlists/{playlist}', [PlaylistController::class, 'show']);
});
