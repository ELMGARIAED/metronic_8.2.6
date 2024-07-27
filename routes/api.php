<?php

use App\Http\Controllers\API\TestController;
use Illuminate\Support\Facades\Route;

Route::prefix('/v1')->as('API')->group(function () {
    Route::get('/test', [TestController::class,'test']);
});
