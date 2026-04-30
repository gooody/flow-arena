<?php

use Illuminate\Support\Facades\Route;
use Modules\Users\Http\Controllers\UsersController;

Route::group(['prefix' => 'api', ], function () {
    Route::group(['prefix' => 'user', 'middleware' => []], function () {
        Route::get('/list', [UsersController::class, 'list'] )->name('api.user.list');
        Route::get('/load/{id}', [UsersController::class, 'load'] )->name('api.user.load');
        Route::post('/save/{id}', [UsersController::class, 'save'] )->name('api.user.save');
        Route::post('/create', [UsersController::class, 'create'] )->name('api.user.create');
        Route::get('/access-groups', [UsersController::class, 'accessGroups'] )->name('api.user.access-groups');
    });
});

