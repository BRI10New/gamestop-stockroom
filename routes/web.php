<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TradeInController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('products', ProductController::class);

Route::get('/trade-ins', [TradeInController::class, 'index'])
    ->name('trade-ins.index');

Route::get('/trade-ins/create', [TradeInController::class, 'create'])
    ->name('trade-ins.create');

Route::post('/trade-ins', [TradeInController::class, 'store'])
    ->name('trade-ins.store');
