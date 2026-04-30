<?php

use Illuminate\Support\Facades\Route;
use Modules\Profile\Http\Controllers\ProfileController;
use Modules\Profile\Http\Controllers\ProfileSettingsController;

Route::group(['prefix' => 'api', ], function () {
    Route::group(['prefix' => 'profile', 'middleware' => []], function () {
        Route::get('/', [ProfileController::class, 'load'] )->name('api.profile.load');
        Route::patch('/save', [ProfileController::class, 'save'] )->name('api.profile.save');
        Route::group(['prefix' => 'settings', 'middleware' => []], function () {
            Route::get('/load', [ProfileSettingsController::class, 'load'] )->name('api.profile.settings.load');
            Route::patch('/update', [ProfileSettingsController::class, 'update'] )->name('api.profile.settings.update');
        });
    });
});

