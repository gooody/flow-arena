<?php

use Illuminate\Support\Facades\Route;
use Modules\Spa\Http\Controllers\SpaController;

Route::get('/{any}', [SpaController::class, 'index'])->where('any', '.*');

