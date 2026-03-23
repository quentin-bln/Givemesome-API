<?php

use App\Http\Controllers\API\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::resource('user', \App\Http\Controllers\V1\UserController::class);
        Route::post('trades/s1', [\App\Http\Controllers\V1\TradeController::class, 'tradeGimesS1']);
        Route::post('trades/s2', [\App\Http\Controllers\V1\TradeController::class, 'tradeGimesS2']);
        Route::post('trades/s3', [\App\Http\Controllers\V1\TradeController::class, 'tradeGimesS3']);
        Route::get('balances', [\App\Http\Controllers\V1\UserController::class, 'getBalance']);
        Route::get('trades', [\App\Http\Controllers\V1\TradeController::class, 'getHistory']);
        Route::get('donations/forme', [\App\Http\Controllers\V1\UserController::class, 'getReceivedTotal']);
        Route::get('donations/forus', [\App\Http\Controllers\V1\UserController::class, 'getSentTotal']);


    });
});

