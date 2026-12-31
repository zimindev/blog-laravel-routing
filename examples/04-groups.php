<?php

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    });
// /admin/orders has the name admin.orders.index
