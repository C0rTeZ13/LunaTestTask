<?php

use App\Http\Controllers\OrganizationsController;
use Illuminate\Support\Facades\Route;

Route::middleware('api.token')->group(function () {
    Route::post('/organizations:search', [OrganizationsController::class, 'search']);
    Route::post('/organizations:in-region', [OrganizationsController::class, 'searchInRegion']);
    Route::get('/organizations/{id}', [OrganizationsController::class, 'get']);
});
