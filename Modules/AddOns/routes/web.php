<?php

use Illuminate\Support\Facades\Route;
use Modules\AddOns\Http\Controllers\AddOnsController;

Route::group(['prefix' => 'api', ], function () {
    Route::group(['prefix' => 'add-on', 'middleware' => []], function () {
        Route::get('/list', [AddOnsController::class, 'list'])->name('api.add-on.list');
        Route::get('/load/{id}', [AddOnsController::class, 'load'] )->name('api.add-on.load');
        Route::patch('/status-change/{id}',  [AddOnsController::class, 'statusChange'])->name('api.add-on.status-change');
    });
});

