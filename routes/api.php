<?php

use App\Http\Controllers\Api\TacticalApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('tactical')->group(function () {
    Route::post('generate',  [TacticalApiController::class, 'generate']);
    Route::get('scenes',     [TacticalApiController::class, 'scenes']);
    Route::get('scenes/{id}', [TacticalApiController::class, 'show']);
    Route::delete('scenes/{id}', [TacticalApiController::class, 'destroy']);
});
