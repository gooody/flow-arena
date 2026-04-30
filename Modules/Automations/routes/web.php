<?php

use Illuminate\Support\Facades\Route;
use Modules\Automations\Http\Controllers\AutomationsController;

Route::group(['prefix' => 'api', ], function () {
    Route::group(['prefix' => 'automation', 'middleware' => []], function () {
        Route::get('/list', [AutomationsController::class, 'list'])->name('api.automation.list');
        Route::get('/addon-list', [AutomationsController::class, 'addonList'])->name('api.automation.addon-list');
        Route::get('/load/{id}', [AutomationsController::class, 'load'])->name('api.automation.load');
        Route::post('/create', [AutomationsController::class, 'create'])->name('api.automation.create');
        Route::patch('/update/{id}',  [AutomationsController::class, 'update'])->name('api.automation.update');
        Route::post('/add/{automationId}/addon', [AutomationsController::class, 'addAddon'])->name('api.automation.add.addon');
        Route::patch('/change/{id}/addon-position', [AutomationsController::class, 'changeAddonPosition'])->name('api.automation.change.addon-position');
        Route::patch('/change/{id}/expansion-point-position', [AutomationsController::class, 'changeExpansionPointPosition'] )->name('api.automation.change.expansion-point-position');
        Route::patch('/change/{id}/addon/{addonId}/form-field', [AutomationsController::class, 'changeAddonFormField'])->name('api.automation.change.addon.form-field');
        Route::delete('/delete/{id}/addon/{addonId}/form-field/{option}', [AutomationsController::class, 'deleteAddonFormField'])->name('api.automation.delete.addon.form-field');
        Route::delete('/delete/{id}/addon/{addonId}', [AutomationsController::class, 'deleteAddon'] )->name('api.automation.delete.addon');
        Route::post('/{automationId}/addon/{addonId}/update-expansion-point', [AutomationsController::class, 'updateExpansionPoint'])->name('api.automation.update.expansion-point');
        Route::post('/{automationId}/addon/{addonId}/create-expansion-point', [AutomationsController::class, 'createExpansionPoint'])->name('api.automation.create.expansion-point');
        Route::delete('/{automationId}/addon/{addonId}/delete-expansion-point/{key}', [AutomationsController::class, 'deleteExpansionPoint'] )->name('api.automation.delete.expansion-point');        
    });
});

