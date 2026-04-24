<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProgramController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    Route::post('/checkout', [TransactionController::class, 'store']);
    Route::get('/reports', [TransactionController::class, 'reports']);
    Route::get('/customers/search', [TransactionController::class, 'searchCustomer']);
    Route::post('/customers', [TransactionController::class, 'storeCustomer']);
    Route::get('/customers', [TransactionController::class, 'indexCustomer']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
