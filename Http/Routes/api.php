<?php

use Modules\StratosCore\Http\Middleware\StratosAuth;
use Modules\StratosCore\Http\Middleware\StratosHeaders;
use Modules\StratosLogbook\Http\Controllers\Api\LogbookController;

// Stratos Core answers the preflights for every api/stratos route, so these are GET only
Route::group(['middleware' => [StratosHeaders::class, StratosAuth::class]], function () {
    Route::get('/pireps', [LogbookController::class, 'pireps']);
    Route::get('/pireps/{id}', [LogbookController::class, 'pirep']);
    Route::get('/stats', [LogbookController::class, 'stats']);
});
