<?php

use Illuminate\Support\Facades\Route;
use Modules\Logs\Http\Controllers\LogsController;

Route::group(['prefix' => 'api', ], function () {
    Route::group(['prefix' => 'log', 'middleware' => []], function () {
        Route::get('/list', [LogsController::class, 'list'])->name('api.log.list');
    });
}); 

