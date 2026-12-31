<?php

Route::resource('posts', PostController::class);
Route::resource('photos', PhotoController::class)->only(['index', 'show']);
Route::apiResource('orders', OrderController::class); // without the form pages
