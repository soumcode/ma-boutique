<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProduitApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/produits', [ProduitApiController::class, 'index']);
Route::get('/produits/{produit}', [ProduitApiController::class, 'show']);

Route::get('/test', function () {
    return response()->json([
        'message' => 'Mon API fonctionne!',
    ]);
});

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::middleware('throttle:60,1')->group(function () {
        Route::post('/produits', [ProduitApiController::class, 'store']);
        Route::put('/produits/{produit}', [ProduitApiController::class, 'update']);
        Route::delete('/produits/{produit}', [ProduitApiController::class, 'destroy']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});
