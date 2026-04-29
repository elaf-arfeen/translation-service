<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\TranslationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::controller(AuthController::class)->group(function (): void {
        Route::post('login','login');
        Route::post('register','register');
    });
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout',[AuthController::class,'logout']);

        Route::name('translation.')->group(function () {

            Route::apiResource('translations', TranslationController::class);

            Route::controller(TranslationController::class)->group(function () {
                Route::get('translation/search', 'search')->name('search');
                Route::get('translation/export', 'export')->name('export');
            });

        });
    });
});
