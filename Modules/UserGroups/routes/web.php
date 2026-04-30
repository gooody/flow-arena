<?php

use Illuminate\Support\Facades\Route;
use Modules\UserGroups\Http\Controllers\UserGroupsController;

Route::group(['prefix' => 'api', ], function () {
    Route::group(['prefix' => 'user', 'middleware' => []], function () {
        Route::group(['prefix' => 'group', 'middleware' => []], function () {
            Route::get('/list', [UserGroupsController::class, 'list'])->name('api.user-group.list');
            Route::get('/load/{id}', [UserGroupsController::class, 'load'])->name('api.user-group.load');
            Route::post('/save/{id}', [UserGroupsController::class, 'save'])->name('api.user-group.save');
            Route::post('/create', [UserGroupsController::class, 'create'] )->name('api.user-group.create');
            Route::get('/available-add-ons', [UserGroupsController::class, 'availableAddOns'])->name('api.user-group.availableAddOns');
            Route::get('/available-servers', [UserGroupsController::class, 'availableServers'])->name('api.user-group.availableServers');
            Route::get('/admin-panel-permissions', [UserGroupsController::class, 'adminPanelPermissions'])->name('api.user-group.adminPanelPermissions');
        });
    });
});

